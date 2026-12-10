<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Pages\Dashboard;
use Filament\Support\Assets\Css;
use Filament\FontProviders\LocalFontProvider;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use App\Http\Middleware\SetLocale;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;

use Jeffgreco13\FilamentBreezy\BreezyCore;
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->globalSearch(false)
            ->login()
            ->authGuard('admin')
            ->brandName('Tech Hub')
            ->favicon(asset('favicon.svg'))
            ->colors(AdminTheme::colors())
            // The faces are declared in the theme file, so no font is fetched from a CDN. The regular
            // weight is preloaded because the chart canvas draws its labels once, on load
            ->font('Alexandria', provider: LocalFontProvider::class, preload: [
                asset('fonts/alexandria/alexandria-arabic-400-normal.woff2'),
                asset('fonts/alexandria/alexandria-latin-400-normal.woff2'),
            ])
            ->assets([
                Css::make('admin-theme', resource_path('css/filament/admin-theme.css')),
            ])
            ->resources([
            ])
            ->databaseNotifications()
            ->databaseNotificationsPolling('20s')
            ->discoverResources(in: app_path('Domain/Dashboard'), for: 'App\Domain\Dashboard')
            ->discoverPages(in: app_path('Domain/Dashboard/Pages'), for: 'App\Domain\Dashboard\Pages')
            ->discoverPages(in: app_path('Domain/Dashboard/Settings/Pages'), for: 'App\Domain\Dashboard\Settings\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Domain/Dashboard/Widgets'), for: 'App\Domain\Dashboard\Widgets')
            ->widgets([
                \App\Domain\Dashboard\Widgets\StatsOverviewWidget::class,
                // AccountWidget::class,
                // FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                SetLocale::class,
            ])->plugins([
                BreezyCore::make()->myProfile(
                    slug: 'my-profile'),
                    FilamentShieldPlugin::make(),

                    // register shield plugin
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
