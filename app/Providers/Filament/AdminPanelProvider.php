<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Pages\Dashboard;
use App\Filament\Admin\Pages\Reports;
use App\Filament\Admin\Pages\SiteSettings;
use App\Filament\Admin\Widgets\AdminStatsOverview;
use App\Filament\Admin\Widgets\ExpiringCouponsWidget;
use App\Filament\Admin\Widgets\PendingBusinessesWidget;
use App\Filament\Admin\Widgets\WelcomeWidget;
use App\Filament\Concerns\ConfiguresBrandPanel;
use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\Login;
use App\Support\PanelBrand;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Icons\Heroicon;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    use ConfiguresBrandPanel;

    public function panel(Panel $panel): Panel
    {
        $panel = $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('DescuentoNic')
            ->brandLogo(PanelBrand::logoHtml('Admin'))
            ->brandLogoHeight('2.4rem')
            ->login(Login::class)
            ->profile(EditProfile::class, isSimple: false)
            ->navigationGroups([
                NavigationGroup::make('Moderación')->icon(Heroicon::OutlinedShieldCheck)->collapsible(false),
                NavigationGroup::make('Catálogo')->icon(Heroicon::OutlinedRectangleStack),
                NavigationGroup::make('Operación')->icon(Heroicon::OutlinedChartBar),
                NavigationGroup::make('Sistema')->icon(Heroicon::OutlinedCog6Tooth),
            ])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([
                Dashboard::class,
                Reports::class,
                SiteSettings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->widgets([
                WelcomeWidget::class,
                AdminStatsOverview::class,
                PendingBusinessesWidget::class,
                ExpiringCouponsWidget::class,
            ])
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
