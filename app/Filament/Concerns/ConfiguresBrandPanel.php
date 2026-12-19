<?php

namespace App\Filament\Concerns;

use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\FontProviders\GoogleFontProvider;
use Illuminate\Support\Facades\Blade;

trait ConfiguresBrandPanel
{
    protected function applyBrandChrome(Panel $panel): Panel
    {
        return $panel
            ->favicon(asset('favicon.svg'))
            ->darkMode(false)
            ->font('DM Sans', provider: GoogleFontProvider::class)
            ->colors([
                'primary' => Color::hex('#E11D48'),
                'danger' => Color::Rose,
                'warning' => Color::Amber,
                'success' => Color::hex('#0F766E'),
                'info' => Color::hex('#2563EB'),
                'gray' => Color::Slate,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('16.5rem')
            ->maxContentWidth('full')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render('@include(\'filament.hooks.panel-styles\')'),
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn (): string => Blade::render('@include(\'filament.hooks.topbar-chrome\')'),
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_AFTER,
                fn (): string => Blade::render('@include(\'filament.hooks.topbar-plus\')'),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_NAV_END,
                fn (): string => Blade::render('@include(\'filament.hooks.sidebar-footer\')'),
            )
            ->renderHook(
                PanelsRenderHook::SIMPLE_LAYOUT_END,
                fn (): string => Blade::render('@include(\'filament.hooks.login-hero\')'),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => Blade::render('@include(\'filament.hooks.login-footer\')'),
            );
    }
}
