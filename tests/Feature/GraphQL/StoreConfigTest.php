<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Illuminate\Support\Facades\DB;
use Webkul\BagistoApi\Tests\GraphQLTestCase;

class StoreConfigTest extends GraphQLTestCase
{
    /**
     * The query constant.
     */
    private const QUERY = <<<'GQL'
        query {
          storeConfig {
            channel
            locale
            guestCheckoutEnabled
            minimumOrderEnabled
            minimumOrderAmount
            minimumOrderMessage
            customerReviewEnabled
            guestReviewEnabled
            compareEnabled
            wishlistEnabled
            buyNowEnabled
            socialLoginProviders
            taxCartDisplayPrices
            emailVerificationRequired
            gdprEnabled
            euWithdrawalEnabled
          }
        }
    GQL;

    /**
     * The extra query constant.
     */
    private const EXTRA_QUERY = <<<'GQL'
        query {
          storeConfig {
            cartSummary
            cartPageEnabled
            miniCartEnabled
            miniCartOfferInfo
            buyNowButtonEnabled
            relatedProductsLimit
            upSellProductsLimit
            crossSellProductsLimit
            socialShareProviders
            socialShareMessage
            loginRedirectTo
            headerOfferTitle
            headerOfferLinkTitle
            headerOfferLink
            orderNumberPrefix
            orderNumberLength
            orderNumberSuffix
          }
        }
    GQL;

    /**
     * The catalog query constant.
     */
    private const CATALOG_QUERY = <<<'GQL'
        query {
          storeConfig {
            productsPerPage
            weightUnit
            addressStreetLines
            taxCalculationBasedOn
            returnWindowDays
            returnAllowedFileTypes
            returnAfterDeclinedAllowed
            richSnippets
            storeInformation
            cookieConsentCategories
          }
        }
    GQL;

    /**
     * Test returns the settings of the current channel.
     */
    public function test_returns_the_settings_of_the_current_channel(): void
    {
        $this->seedRequiredData();

        $response = $this->graphQL(self::QUERY);

        $response->assertOk();
        expect($response->json('errors'))->toBeNull();
        expect($response->json('data.storeConfig.channel'))->toBe(core()->getCurrentChannel()->code);
        expect($response->json('data.storeConfig.guestCheckoutEnabled'))->toBeBool();
        expect($response->json('data.storeConfig.socialLoginProviders'))->toBeArray();
    }

    /**
     * Test guest checkout follows the store setting.
     */
    public function test_guest_checkout_follows_the_store_setting(): void
    {
        $this->seedRequiredData();

        $this->storeSetting('sales.checkout.shopping_cart.allow_guest_checkout', '0');
        expect($this->graphQL(self::QUERY)->json('data.storeConfig.guestCheckoutEnabled'))->toBeFalse();

        $this->storeSetting('sales.checkout.shopping_cart.allow_guest_checkout', '1');
        expect($this->graphQL(self::QUERY)->json('data.storeConfig.guestCheckoutEnabled'))->toBeTrue();
    }

    /**
     * Test minimum order values are returned.
     */
    public function test_minimum_order_values_are_returned(): void
    {
        $this->seedRequiredData();

        $this->storeSetting('sales.order_settings.minimum_order.enable', '1');
        $this->storeSetting('sales.order_settings.minimum_order.minimum_order_amount', '25.5');
        $this->storeSetting('sales.order_settings.minimum_order.description', 'Minimum is 25.5');

        $data = $this->graphQL(self::QUERY)->json('data.storeConfig');

        expect($data['minimumOrderEnabled'])->toBeTrue();
        expect($data['minimumOrderAmount'])->toBe(25.5);
        expect($data['minimumOrderMessage'])->toBe('Minimum is 25.5');
    }

    /**
     * Test only enabled social login providers are listed.
     */
    public function test_only_enabled_social_login_providers_are_listed(): void
    {
        $this->seedRequiredData();

        foreach ([
            'google' => '1',
            'facebook' => '0',
            'linkedin' => '1',
        ] as $provider => $value) {
            $this->storeSetting('customer.settings.social_login.enable_'.$provider, $value);
            $this->storeSetting('customer.settings.social_login.'.$provider.'_client_id', 'id-'.$provider);
        }

        expect($this->graphQL(self::QUERY)->json('data.storeConfig.socialLoginProviders'))->toBe(['google', 'linkedin']);
    }

    /**
     * Test review and tax settings are returned.
     */
    public function test_review_and_tax_settings_are_returned(): void
    {
        $this->seedRequiredData();

        $this->storeSetting('catalog.products.review.guest_review', '1');
        $this->storeSetting('sales.taxes.shopping_cart.display_prices', 'including_tax');

        $data = $this->graphQL(self::QUERY)->json('data.storeConfig');

        expect($data['guestReviewEnabled'])->toBeTrue();
        expect($data['taxCartDisplayPrices'])->toBe('including_tax');
    }

    /**
     * Test cart, product page, header and order number settings are returned.
     */
    public function test_cart_product_and_header_settings_are_returned(): void
    {
        $this->seedRequiredData();

        $this->storeSetting('sales.checkout.mini_cart.summary', 'display_item_quantity');
        $this->storeSetting('sales.checkout.shopping_cart.cart_page', '0');
        $this->storeSetting('catalog.products.product_view_page.no_of_related_products', '6');
        $this->storeSetting('catalog.products.cart_view_page.no_of_cross_sells_products', '3');
        $this->storeSetting('catalog.products.product_view_page.buy_now_button_display', '1');
        $this->storeSetting('catalog.products.social_share.enabled', '1');
        $this->storeSetting('catalog.products.social_share.facebook', '1');
        $this->storeSetting('catalog.products.social_share.twitter', '0');
        $this->storeSetting('general.content.header_offer.title', 'Free shipping');
        $this->storeSetting('sales.order_settings.order_number.order_number_length', '8');

        $response = $this->graphQL(self::EXTRA_QUERY);

        expect($response->json('errors'))->toBeNull();

        $data = $response->json('data.storeConfig');

        expect($data['cartSummary'])->toBe('display_item_quantity');
        expect($data['cartPageEnabled'])->toBeFalse();
        expect($data['relatedProductsLimit'])->toBe(6);
        expect($data['crossSellProductsLimit'])->toBe(3);
        expect($data['buyNowButtonEnabled'])->toBeTrue();
        expect($data['socialShareProviders'])->toBe(['facebook']);
        expect($data['headerOfferTitle'])->toBe('Free shipping');
        expect($data['orderNumberLength'])->toBe(8);
        expect($data['loginRedirectTo'])->toBeString();
    }

    /**
     * Test catalog, tax, compliance and return settings are returned.
     */
    public function test_catalog_tax_compliance_and_return_settings_are_returned(): void
    {
        $this->seedRequiredData();

        $this->storeSetting('general.general.locale_options.weight_unit', 'lbs');
        $this->storeSetting('customer.address.information.street_lines', '3');
        $this->storeSetting('sales.taxes.calculation.based_on', 'billing_address');
        $this->storeSetting('sales.rma.setting.default_allow_days', '14');
        $this->storeSetting('sales.rma.setting.allowed_file_extension', 'png,jpg');
        $this->storeSetting('sales.rma.setting.allowed_new_rma_request_for_declined_request', 'yes');

        $response = $this->graphQL(self::CATALOG_QUERY);

        expect($response->json('errors'))->toBeNull();

        $data = $response->json('data.storeConfig');

        expect($data['weightUnit'])->toBe('lbs');
        expect($data['addressStreetLines'])->toBe(3);
        expect($data['taxCalculationBasedOn'])->toBe('billing_address');
        expect($data['returnWindowDays'])->toBe(14);
        expect($data['returnAllowedFileTypes'])->toBe(['png', 'jpg']);
        expect($data['returnAfterDeclinedAllowed'])->toBeTrue();
        expect($data['productsPerPage'])->toBeInt();
        expect($data['richSnippets'])->toBeArray();
        expect($data['storeInformation'])->toBeArray();
        expect($data['cookieConsentCategories'])->toBeArray();
    }

    /**
     * Test secret settings are not queryable.
     */
    public function test_secret_settings_are_not_queryable(): void
    {
        $this->seedRequiredData();

        $response = $this->graphQL('query { storeConfig { googleClientSecret } }');

        expect($response->json('errors'))->not->toBeNull();
    }

    /**
     * Store setting.
     */
    private function storeSetting(string $code, ?string $value): void
    {
        DB::table('core_config')->where('code', $code)->delete();

        if ($value !== null) {
            DB::table('core_config')->insert([
                'code' => $code,
                'value' => $value,
                'channel_code' => core()->getRequestedChannelCode(),
                'locale_code' => core()->getRequestedLocaleCode(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->forgetCoreConfigCache();
    }
}
