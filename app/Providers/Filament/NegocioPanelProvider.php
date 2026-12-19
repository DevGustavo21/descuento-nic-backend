<?php

namespace App\Providers\Filament;

use App\Filament\Concerns\ConfiguresBrandPanel;
use App\Filament\Negocio\Pages\BusinessProfile;
use App\Filament\Negocio\Pages\CanjearCupon;
use App\Filament\Negocio\Pages\Dashboard;
use App\Filament\Negocio\Widgets\BusinessStatusWidget;
use App\Filament\Negocio\Widgets\ExpiringCouponsWidget;
use App\Filament\Negocio\Widgets\NegocioOverviewWidget;
use App\Filament\Negocio\Widgets\RecentRedemptionsWidget;
use App\Filament\Negocio\Widgets\RedemptionsTrendChart;
use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Auth\RegisterBusiness;
use App\Support\PanelBrand;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class NegocioPanelProvider extends PanelProvider
{
    use ConfiguresBrandPanel;

    public function panel(Panel $panel): Panel
    {
        $panel = $panel
            ->id('negocio')
            ->path('negocio')
            ->brandName('DescuentoNic Negocios')
            ->brandLogo(PanelBrand::logoHtml('Negocios'))
            ->brandLogoHeight('2.4rem')
            ->login(Login::class)
            ->registration(RegisterBusiness::class)
            ->emailVerification()
            ->profile(EditProfile::class, isSimple: false)
            ->homeUrl(fn (): string => auth()->user()?->isCollaborator()
                ? CanjearCupon::getUrl()
                : Dashboard::getUrl())
            ->userMenuItems([
                'profile' => fn (Action $action): Action => $action
                    ->visible(fn (): bool => ! auth()->user()?->isCollaborator()),
            ])
            ->navigationGroups([
                NavigationGroup::make('Cupones')->icon(Heroicon::OutlinedTicket)->collapsible(false),
                NavigationGroup::make('Negocio')->icon(Heroicon::OutlinedBuildingStorefront),
            ])
            ->discoverResources(in: app_path('Filament/Negocio/Resources'), for: 'App\\Filament\\Negocio\\Resources')
            ->discoverPages(in: app_path('Filament/Negocio/Pages'), for: 'App\\Filament\\Negocio\\Pages')
            ->pages([
                Dashboard::class,
                CanjearCupon::class,
                BusinessProfile::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Negocio/Widgets'), for: 'App\\Filament\\Negocio\\Widgets')
            ->widgets([
                BusinessStatusWidget::class,
                NegocioOverviewWidget::class,
                RedemptionsTrendChart::class,
                ExpiringCouponsWidget::class,
                RecentRedemptionsWidget::class,
            ])
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn (): string => Blade::render('@include(\'filament.hooks.impersonation-banner\')'),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render('@include(\'filament.hooks.panel-scripts\')'),
            )
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);

        return $this->applyBrandChrome($panel);
    }
}
