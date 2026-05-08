<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Teal,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
                // OrderSettingsPage is kept for order code prefix and payment method settings.
                // The shipping section within it is a vendor field we cannot remove without
                // overriding the entire page — it is harmless to leave it as-is since
                // we never use shipping in fulfillment.
                \TomatoPHP\FilamentEcommerce\Filament\Pages\OrderSettingsPage::class,
                \TomatoPHP\FilamentEcommerce\Filament\Pages\OrderStatusSettingsPage::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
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
            ])
            ->plugins([
                \TomatoPHP\FilamentEcommerce\FilamentEcommercePlugin::make()
                    ->useProduct(false)        // We use our custom DigitalProductResource
                    ->useOrder(false)          // We use our custom OrderResource
                    ->useAccounts(true)
                    ->useCompany(true)
                    ->useShippingVendor(false) // Digital products need no shipping
                    ->useCoupon(true)
                    ->useGiftCard(true)
                    ->useReferralCode(true)
                    ->useWidgets(true)
                    ->useSettings(true)
                    ->useOrderSettings(true)
                    ->showOrderAccount(true),
                \TomatoPHP\FilamentInvoices\FilamentInvoicesPlugin::make(),
                \TomatoPHP\FilamentPayments\FilamentPaymentsPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
