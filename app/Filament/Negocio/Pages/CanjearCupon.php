<?php

namespace App\Filament\Negocio\Pages;

use App\Models\Coupon;
use App\Services\RedeemCoupon;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View as SchemaView;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;
use UnitEnum;

class CanjearCupon extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::QrCode;

    protected static string|UnitEnum|null $navigationGroup = 'Cupones';

    protected static ?string $navigationLabel = 'Canjear';

    protected static ?string $title = 'Canjear cupón';

    protected static ?string $slug = 'canjear';

    protected static ?int $navigationSort = 0;

    protected ?string $heading = 'Canjear cupón';

    protected ?string $subheading = 'Escaneá el QR del cliente o escribí el código, y pedí su teléfono.';

    /**
     * @var array<string, mixed>
     */
    protected array $extraBodyAttributes = [
        'class' => 'dn-canje-page',
    ];

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public ?string $code = null;

    /**
     * Centered feedback modal (replaces corner toasts on this page).
     *
     * @var array{type: string, title: string, body?: string}|null
     */
    public ?array $feedback = null;

    public static function getRoutePath(\Filament\Panel $panel): string
    {
        return '/canjear/{code?}';
    }

    public static function getRelativeRouteName(\Filament\Panel $panel): string
    {
        return 'canjear';
    }

    public static function getNavigationItemActiveRoutePattern(): string
    {
        return static::getRouteName().'*';
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->business_id;
    }

    public function mount(?string $code = null): void
    {
        $normalized = $code ? strtoupper(preg_replace('/\s+/', '', $code) ?? '') : null;

        $this->code = $normalized;
        $this->form->fill([
            'code' => $normalized,
            'customer_phone' => null,
            'notes' => null,
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Datos del canje')
                    ->description('Código + teléfono del cliente. La nota es opcional.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('code')
                            ->label('Código del cupón')
                            ->required()
                            ->live(debounce: 600)
                            ->autocomplete(false)
                            ->placeholder('Ej. BURGER30')
                            ->extraInputAttributes([
                                'style' => 'text-transform:uppercase; letter-spacing:0.08em; font-weight:700;',
                                'class' => 'dn-canje-code',
                            ])
                            ->helperText('Escaneá el QR o escribí el código.')
                            ->columnSpan(1),
                        TextInput::make('customer_phone')
                            ->label('Teléfono del cliente')
                            ->tel()
                            ->required()
                            ->placeholder('8888 0000')
                            ->helperText('Un canje por número y cupón.')
                            ->columnSpan(1),
                        TextInput::make('notes')
                            ->label('Nota (opcional)')
                            ->placeholder('Ej. mesa 4, promo caja')
                            ->maxLength(120)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            SchemaView::make('filament.negocio.pages.canjear-feedback')
                ->viewData(fn (): array => [
                    'feedback' => $this->feedback,
                ]),
            SchemaView::make('filament.negocio.pages.canjear-hint')
                ->viewData(fn (): array => [
                    'preview' => $this->couponPreview(),
                ]),
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('redeem')
                ->extraAttributes(['class' => 'dn-canje-form'])
                ->footer([
                    Actions::make([
                        Action::make('clear')
                            ->label('Limpiar')
                            ->color('gray')
                            ->outlined()
                            ->action(function (): void {
                                $this->form->fill([
                                    'code' => null,
                                    'customer_phone' => null,
                                    'notes' => null,
                                ]);
                                $this->code = null;
                                $this->feedback = null;
                            }),
                        Action::make('redeem')
                            ->label('Registrar canje')
                            ->icon(Heroicon::OutlinedCheckCircle)
                            ->color('primary')
                            ->keyBindings(['mod+enter'])
                            ->submit('redeem'),
                    ])
                        ->alignment(\Filament\Support\Enums\Alignment::End)
                        ->extraAttributes(['class' => 'dn-canje-actions']),
                ]),
        ]);
    }

    public function dismissFeedback(): void
    {
        $this->feedback = null;
    }

    public function redeem(): void
    {
        $businessId = auth()->user()?->business_id;

        abort_unless($businessId, 403);

        $this->feedback = null;

        $data = $this->form->getState();
        $source = filled($this->code) ? 'qr' : 'in_store';

        try {
            $result = app(RedeemCoupon::class)->handleForBusiness(
                $businessId,
                $data['code'],
                $data['customer_phone'],
                $source,
                $data['notes'] ?? null,
                auth()->id(),
            );

            $coupon = $result['coupon'];

            $this->feedback = [
                'type' => 'success',
                'title' => 'Canje registrado',
                'body' => $coupon->code.' · quedan '.$coupon->remainingRedemptions().' de '.$coupon->max_redemptions,
            ];

            $this->form->fill([
                'code' => null,
                'customer_phone' => null,
                'notes' => null,
            ]);
            $this->code = null;
        } catch (ValidationException $exception) {
            $message = collect($exception->errors())->flatten()->first() ?: 'No se pudo registrar el canje.';

            $this->feedback = [
                'type' => 'danger',
                'title' => $message,
                'body' => 'Revisá el código y el teléfono e intentá de nuevo.',
            ];
        }
    }

    /**
     * @return array{title: string, discount: string, remaining: int, max: int}|null
     */
    protected function couponPreview(): ?array
    {
        $businessId = auth()->user()?->business_id;
        $code = $this->data['code'] ?? $this->code;

        if (! $businessId || blank($code)) {
            return null;
        }

        $normalized = strtoupper(preg_replace('/\s+/', '', (string) $code) ?? '');

        $coupon = Coupon::query()
            ->where('business_id', $businessId)
            ->whereRaw('UPPER(code) = ?', [$normalized])
            ->first();

        if (! $coupon) {
            return null;
        }

        return [
            'title' => $coupon->title,
            'discount' => $coupon->discountLabel(),
            'remaining' => $coupon->remainingRedemptions(),
            'max' => $coupon->max_redemptions,
        ];
    }
}
