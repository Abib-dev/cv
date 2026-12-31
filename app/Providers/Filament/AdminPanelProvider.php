<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Pages\Dashboard;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                <style>
                    .cv-folder-card { position: relative; }

                    .cv-section-card {
                        min-height: 150px;
                        overflow: hidden;
                        border: 1px solid rgb(226 232 240);
                        border-radius: 18px;
                        background:
                            linear-gradient(145deg, rgb(255 255 255 / .98), rgb(248 250 252 / .96));
                        box-shadow: 0 10px 30px -18px rgb(15 23 42 / .28);
                        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
                    }

                    .cv-section-card::before {
                        content: '';
                        position: absolute;
                        inset: 0 auto 0 0;
                        width: 4px;
                        background: linear-gradient(180deg, rgb(232 179 112), rgb(190 135 74));
                    }

                    .cv-section-card:hover {
                        transform: translateY(-4px);
                        border-color: rgb(232 179 112);
                        box-shadow: 0 18px 42px -24px rgb(120 82 46 / .48);
                    }

                    .cv-section-card .fi-ta-record-content-ctn {
                        min-height: 150px;
                        padding: 22px 24px;
                    }

                    .cv-section-card .cv-section-image {
                        width: 100%;
                        height: 120px;
                        object-fit: cover;
                        border-radius: 12px;
                        margin-bottom: 14px;
                        background: rgb(226 232 240);
                    }

                    .dark .cv-section-card {
                        border-color: rgb(51 65 85);
                        background:
                            linear-gradient(145deg, rgb(30 41 59), rgb(15 23 42));
                        box-shadow: 0 16px 36px -24px rgb(0 0 0 / .7);
                    }

                    .dark .cv-section-card:hover {
                        border-color: rgb(232 179 112);
                    }

                    .cv-folder-card .fi-ta-actions {
                        position: absolute;
                        display: flex;
                        flex-direction: row;
                        flex-wrap: nowrap;
                        gap: 12px;
                        width: max-content;
                        top: 8px;
                        right: 8px;
                        z-index: 20;
                        opacity: 0;
                        transition: opacity 150ms ease;
                    }

                    .cv-folder-card:hover .fi-ta-actions,
                    .cv-folder-card .fi-ta-actions:focus-within,
                    .cv-folder-card .fi-ta-actions:has([aria-expanded="true"]) {
                        opacity: 1;
                    }

                    @media (hover: none) {
                        .cv-folder-card .fi-ta-actions { opacity: 1; }
                    }
                </style>
                HTML),
            )
            ->navigationGroups([
                NavigationGroup::make('I miei CV'),
                NavigationGroup::make('Candidature')->collapsed(),
                NavigationGroup::make('Contenuti CV')->collapsed(),
                NavigationGroup::make('Impostazioni')->collapsed(),
            ])
            ->path('admin')
            ->login(Login::class)
            ->brandName('CV Manager')
            ->brandLogo(new HtmlString(
                '<span class="fi-brand"><img src="/management-cv.svg" alt="CV Manager"><span>CV Manager</span></span>'
            ))
            ->brandLogoHeight('2rem')
            ->favicon('/management-cv.svg')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->defaultThemeMode(ThemeMode::Light)
            ->colors([
                'primary' => Color::Slate,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
