<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Illuminate\Support\Str;
use Webkul\BagistoApi\Models\EuWithdrawalStatus;
use Webkul\BagistoApi\Models\GdprStatus;
use Webkul\BagistoApi\Models\StoreConfig;
use Webkul\Customer\AddressSettings;
use Webkul\Product\Helpers\Toolbar;

class StoreConfigProvider implements ProviderInterface
{
    /**
     * Social login providers the API can sign a customer in with. A provider is listed only
     * when it is switched on and its client id is saved; the id itself is never returned.
     */
    private const SOCIAL_LOGIN_PROVIDERS = ['google', 'facebook', 'linkedin'];

    /**
     * Social networks a product can be shared to, in the order the storefront lists them.
     */
    private const SOCIAL_SHARE_PROVIDERS = ['facebook', 'twitter', 'pinterest', 'whatsapp', 'linkedin', 'email'];

    /**
     * Cookie categories a customer can accept or refuse.
     */
    private const COOKIE_CONSENT_CATEGORIES = [
        'strictly_necessary',
        'basic_interaction',
        'experience_enhancement',
        'measurements',
        'targeting_advertising',
    ];

    /**
     * Product structured data blocks a store can switch on.
     */
    private const RICH_SNIPPET_PRODUCT_FIELDS = [
        'show_sku', 'show_weight', 'show_categories', 'show_images', 'show_reviews', 'show_ratings', 'show_offers',
    ];

    /**
     * Store address and contact settings printed on customer documents.
     */
    private const STORE_INFORMATION_FIELDS = [
        'store_name', 'address', 'city', 'state', 'country', 'zipcode', 'vat_number', 'contact', 'bank_details',
    ];

    /**
     * Provide.
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        return [self::build()];
    }

    /**
     * Build.
     */
    public static function build(): StoreConfig
    {
        $channel = core()->getCurrentChannel();

        $config = new StoreConfig;

        $config->id = $channel->code;
        $config->channel = $channel->code;
        $config->locale = app()->getLocale();

        self::fillCheckout($config);
        self::fillReviews($config);
        self::fillCatalog($config);
        self::fillCustomer($config);
        self::fillTax($config);
        self::fillHeader($config);
        self::fillContent($config);
        self::fillReturns($config);

        $config->gdpr_enabled = (bool) FeatureStatusProvider::build(GdprStatus::class)->enabled;
        $config->eu_withdrawal_enabled = (bool) FeatureStatusProvider::build(EuWithdrawalStatus::class)->enabled;

        return $config;
    }

    /**
     * Fill checkout.
     */
    private static function fillCheckout(StoreConfig $config): void
    {
        $config->guest_checkout_enabled = self::flag('sales.checkout.shopping_cart.allow_guest_checkout');
        $config->cart_cross_sell_enabled = self::flag('sales.checkout.shopping_cart.cross_sell');
        $config->estimate_shipping_enabled = self::flag('sales.checkout.shopping_cart.estimate_shipping');
        $config->reorder_enabled = self::flag('sales.order_settings.reorder.shop');
        $config->admin_reorder_enabled = self::flag('sales.order_settings.reorder.admin');
        $config->backorders_enabled = self::flag('catalog.inventory.stock_options.back_orders');
        $config->cart_summary = self::text('sales.checkout.mini_cart.summary') ?? 'display_number_of_items_in_cart';
        $config->cart_page_enabled = self::flag('sales.checkout.shopping_cart.cart_page');
        $config->mini_cart_enabled = self::flag('sales.checkout.mini_cart.display_mini_cart');
        $config->mini_cart_offer_info = self::text('sales.checkout.mini_cart.offer_info');

        $config->order_number_prefix = self::text('sales.order_settings.order_number.order_number_prefix');
        $config->order_number_length = self::integer('sales.order_settings.order_number.order_number_length');
        $config->order_number_suffix = self::text('sales.order_settings.order_number.order_number_suffix');
        $config->order_number_generator = self::text('sales.order_settings.order_number.order_number_generator');
        $config->order_max_retry_attempts = self::integer('sales.order_settings.order_creation.max_retry_attempts') ?? 3;

        $config->minimum_order_enabled = self::flag('sales.order_settings.minimum_order.enable');
        $config->minimum_order_amount = self::number('sales.order_settings.minimum_order.minimum_order_amount');
        $config->minimum_order_includes_discount = self::flag('sales.order_settings.minimum_order.include_discount_amount');
        $config->minimum_order_includes_tax = self::flag('sales.order_settings.minimum_order.include_tax_to_amount');
        $config->minimum_order_message = self::text('sales.order_settings.minimum_order.description');
    }

    /**
     * Fill reviews.
     */
    private static function fillReviews(StoreConfig $config): void
    {
        $config->customer_review_enabled = self::flag('catalog.products.review.customer_review');
        $config->guest_review_enabled = self::flag('catalog.products.review.guest_review');
        $config->reviewer_name_censored = self::flag('catalog.products.review.censoring_reviewer_name');
        $config->review_summary = self::text('catalog.products.review.summary');
    }

    /**
     * Fill catalog.
     */
    private static function fillCatalog(StoreConfig $config): void
    {
        $config->compare_enabled = self::flag('catalog.products.settings.compare_option');
        $config->image_search_enabled = self::flag('catalog.products.settings.image_search');
        $config->wishlist_enabled = self::flag('customer.settings.wishlist.wishlist_option');
        $config->buy_now_enabled = self::flag('catalog.products.product_view_page.buy_now_button_display');
        $config->buy_now_button_enabled = $config->buy_now_enabled;
        $config->social_share_enabled = self::flag('catalog.products.social_share.enabled');
        $config->social_share_providers = self::socialShareProviders();
        $config->social_share_message = self::text('catalog.products.social_share.share_message');
        $config->related_products_limit = self::integer('catalog.products.product_view_page.no_of_related_products');
        $config->up_sell_products_limit = self::integer('catalog.products.product_view_page.no_of_up_sells_products');
        $config->cross_sell_products_limit = self::integer('catalog.products.cart_view_page.no_of_cross_sells_products');

        $config->products_per_page = app(Toolbar::class)->getDefaultLimit();
        $config->listing_mode = self::text('catalog.products.storefront.mode') ?? 'grid';
        $config->default_sort_by = self::text('catalog.products.storefront.sort_by') ?? 'price-desc';
    }

    /**
     * Fill customer.
     */
    private static function fillCustomer(StoreConfig $config): void
    {
        $config->email_verification_required = self::flag('customer.settings.email.verification');
        $config->newsletter_enabled = self::flag('customer.settings.newsletter.subscription');
        $config->captcha_enabled = self::flag('customer.captcha.credentials.status');
        $config->captcha_site_key = self::text('customer.captcha.credentials.site_key');
        $config->signup_newsletter_enabled = self::flag('customer.settings.create_new_account_options.news_letter');
        $config->login_redirect_to = self::text('customer.settings.login_options.redirected_to_page') ?? 'home';
        $config->address_country_required = self::flag('customer.address.requirements.country');
        $config->address_state_required = self::flag('customer.address.requirements.state');
        $config->address_postcode_required = self::flag('customer.address.requirements.postcode');
        $config->address_street_lines = max(1, self::integer('customer.address.information.street_lines') ?? 1);
        $config->address_allowed_countries = class_exists(AddressSettings::class)
            ? app(AddressSettings::class)->allowedCountryCodes()
            : [];

        $config->social_login_providers = array_values(array_filter(
            self::SOCIAL_LOGIN_PROVIDERS,
            fn (string $provider): bool => self::flag('customer.settings.social_login.enable_'.$provider)
                && self::text('customer.settings.social_login.'.$provider.'_client_id') !== null,
        ));
    }

    /**
     * Fill tax.
     */
    private static function fillTax(StoreConfig $config): void
    {
        $config->tax_cart_display_prices = self::text('sales.taxes.shopping_cart.display_prices');
        $config->tax_cart_display_subtotal = self::text('sales.taxes.shopping_cart.display_subtotal');
        $config->tax_cart_display_shipping = self::text('sales.taxes.shopping_cart.display_shipping_amount');
        $config->tax_cart_show_breakdown = self::flag('sales.taxes.shopping_cart.show_tax_breakdown');

        $config->tax_order_display_prices = self::text('sales.taxes.sales.display_prices');
        $config->tax_order_display_subtotal = self::text('sales.taxes.sales.display_subtotal');
        $config->tax_order_display_shipping = self::text('sales.taxes.sales.display_shipping_amount');

        $config->tax_calculation_based_on = self::text('sales.taxes.calculation.based_on') ?? 'shipping_address';
        $config->tax_product_prices = self::text('sales.taxes.calculation.product_prices') ?? 'excluding_tax';
        $config->tax_shipping_prices = self::text('sales.taxes.calculation.shipping_prices') ?? 'excluding_tax';
        $config->tax_shipping_category_id = self::integer('sales.taxes.categories.shipping') ?: null;
        $config->tax_product_category_id = self::integer('sales.taxes.categories.product') ?: null;
        $config->tax_apply_on = self::text('sales.taxes.calculation.apply_tax_on') ?? 'after_discount';
        $config->tax_default_country = self::text('sales.taxes.default_destination_calculation.country');
        $config->tax_default_state = self::text('sales.taxes.default_destination_calculation.state');
        $config->tax_default_postcode = self::text('sales.taxes.default_destination_calculation.post_code');
        $config->store_information = self::storeInformation();
    }

    /**
     * Fill header.
     */
    private static function fillHeader(StoreConfig $config): void
    {
        $config->header_offer_title = self::text('general.content.header_offer.title');
        $config->header_offer_link_title = self::text('general.content.header_offer.redirection_title');
        $config->header_offer_link = self::text('general.content.header_offer.redirection_link');
    }

    /**
     * Fill content.
     */
    private static function fillContent(StoreConfig $config): void
    {
        $config->search_min_query_length = self::integer('search_engines.elastic.settings.min_query_length') ?? 0;
        $config->search_max_query_length = self::integer('search_engines.elastic.settings.max_query_length') ?: 1000;
        $config->category_view = self::text('general.design.categories.category_view') ?? 'default';
        $config->breadcrumbs_enabled = self::flag('general.general.breadcrumbs.shop');
        $config->footer_copyright = self::text('general.content.footer.copyright_content');
        $config->weight_unit = self::text('general.general.locale_options.weight_unit') ?? 'kgs';
        $config->custom_css = self::text('general.content.custom_scripts.custom_css');
        $config->custom_javascript = self::text('general.content.custom_scripts.custom_javascript');
        $config->speculation_rules = self::flag('general.content.speculation_rules.enabled') ? core()->getSpeculationRules() : null;
        $config->sitemap_enabled = self::flag('general.sitemap.settings.enabled');
        $config->contact_name = self::text('emails.configure.email_settings.contact_name');
        $config->contact_email = self::text('emails.configure.email_settings.contact_email');
        $config->rich_snippets = self::richSnippets();
        $config->ai_image_search_enabled = self::aiFeature('image_search');
        $config->ai_review_translation_enabled = self::aiFeature('review_translation');
        $config->ai_checkout_message_enabled = self::aiFeature('checkout_message');

        $config->gdpr_agreement_enabled = self::flag('general.gdpr.agreement.enabled');
        $config->gdpr_agreement_label = self::text('general.gdpr.agreement.agreement_label');
        $config->gdpr_agreement_content = self::text('general.gdpr.agreement.agreement_content');
        $config->cookie_consent_enabled = self::flag('general.gdpr.cookie.enabled');
        $config->cookie_consent_position = self::text('general.gdpr.cookie.position') ?? 'bottom-left';
        $config->cookie_consent_description = self::text('general.gdpr.cookie.description');
        $config->cookie_consent_static_block_identifier = self::text('general.gdpr.cookie.static_block_identifier');
        $config->cookie_consent_categories = collect(self::COOKIE_CONSENT_CATEGORIES)
            ->mapWithKeys(fn (string $category): array => [$category => self::text('general.gdpr.cookie_consent.'.$category)])
            ->all();
    }

    /**
     * Fill returns.
     */
    private static function fillReturns(StoreConfig $config): void
    {
        $config->return_window_days = self::integer('sales.rma.setting.default_allow_days') ?? 0;
        $config->return_policy = self::text('sales.rma.setting.return_policy');
        $config->return_allowed_file_types = self::list('sales.rma.setting.allowed_file_extension');
        $config->return_allowed_product_types = self::list('sales.rma.setting.select_allowed_product_type');
        $config->return_after_cancelled_allowed = core()->getConfigData('sales.rma.setting.allowed_new_rma_request_for_cancelled_request') === 'yes';
        $config->return_after_declined_allowed = core()->getConfigData('sales.rma.setting.allowed_new_rma_request_for_declined_request') === 'yes';
    }

    /**
     * The structured data blocks the storefront prints on product and category pages.
     *
     * @return array<string, array<string, bool>>
     */
    private static function richSnippets(): array
    {
        $products = collect(self::RICH_SNIPPET_PRODUCT_FIELDS)
            ->mapWithKeys(fn (string $field): array => [Str::camel($field) => self::flag('catalog.rich_snippets.products.'.$field)])
            ->all();

        return [
            'products' => ['enabled' => self::flag('catalog.rich_snippets.products.enable')] + $products,
            'categories' => [
                'enabled' => self::flag('catalog.rich_snippets.categories.enable'),
                'showSearchInputField' => self::flag('catalog.rich_snippets.categories.show_search_input_field'),
            ],
        ];
    }

    /**
     * Whether a Magic AI storefront feature is on, which also needs Magic AI itself to be on.
     */
    private static function aiFeature(string $feature): bool
    {
        return self::flag('magic_ai.general.settings.enabled')
            && self::flag('magic_ai.storefront_features.'.$feature.'.enabled');
    }

    /**
     * The store address and contact details printed on customer documents.
     *
     * @return array<string, string|null>
     */
    private static function storeInformation(): array
    {
        return collect(self::STORE_INFORMATION_FIELDS)
            ->mapWithKeys(fn (string $field): array => [Str::camel($field) => self::text('sales.shipping.origin.'.$field)])
            ->all();
    }

    /**
     * A comma separated multiselect setting as a list.
     *
     * @return array<int, string>
     */
    private static function list(string $code): array
    {
        return collect(explode(',', (string) core()->getConfigData($code)))
            ->map(fn (string $value): string => trim($value))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * The social networks a product can be shared to, empty when sharing is off.
     *
     * @return array<int, string>
     */
    private static function socialShareProviders(): array
    {
        if (! self::flag('catalog.products.social_share.enabled')) {
            return [];
        }

        return array_values(array_filter(
            self::SOCIAL_SHARE_PROVIDERS,
            fn (string $provider): bool => self::flag('catalog.products.social_share.'.$provider),
        ));
    }

    /**
     * Flag.
     */
    private static function flag(string $code): bool
    {
        return filter_var(core()->getConfigData($code), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Number.
     */
    private static function number(string $code): ?float
    {
        $value = core()->getConfigData($code);

        return is_numeric($value) ? (float) $value : null;
    }

    /**
     * Integer.
     */
    private static function integer(string $code): ?int
    {
        $value = self::number($code);

        return $value === null ? null : (int) $value;
    }

    /**
     * Text.
     */
    private static function text(string $code): ?string
    {
        $value = core()->getConfigData($code);

        return is_string($value)
            && $value !== '' ? $value : null;
    }
}
