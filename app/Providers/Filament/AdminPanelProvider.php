<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Pages\Dashboard;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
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
        // The theme's URL carries a hash of the published file, so browsers fetch it again after
        // every `php artisan filament:assets` instead of keeping a stale copy
        $theme = public_path('css/app/admin-theme.css');
        FilamentAsset::appVersion(is_file($theme) ? substr((string) md5_file($theme), 0, 10) : null);

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->globalSearch(false)
            ->login()
            ->authGuard('admin')
            ->brandName('Tech Hub')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.25rem')
            // Versioned by content: Chrome keeps tab icons per URL, so a changed icon needs a new URL
            ->favicon(asset('favicon.svg').'?v='.substr((string) md5_file(public_path('favicon.svg')), 0, 10))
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
