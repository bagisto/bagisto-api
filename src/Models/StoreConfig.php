<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Response;
use Webkul\BagistoApi\Resolver\StoreConfigQueryResolver;
use Webkul\BagistoApi\State\StoreConfigProvider;

#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'StoreConfig',
    paginationEnabled: false,
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/store-config',
            provider: StoreConfigProvider::class,
            paginationEnabled: false,
            openapi: new Operation(
                tags: ['Store Configuration'],
                summary: 'Get the Public Store Settings of the Current Channel',
                description: 'Returns the settings a storefront or app needs before the customer logs in: guest checkout, minimum order amount, review rules, compare and wishlist switches, social login providers, tax display and optional features. Only non-secret settings are returned. Send `X-Channel` and `X-Locale` to read another channel or locale.',
                responses: [
                    '200' => new Response(
                        description: 'The store settings of the current channel.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 'default',
                                        'channel' => 'default',
                                        'locale' => 'en',
                                        'guestCheckoutEnabled' => true,
                                        'cartCrossSellEnabled' => true,
                                        'estimateShippingEnabled' => true,
                                        'reorderEnabled' => true,
                                        'minimumOrderEnabled' => true,
                                        'minimumOrderAmount' => 25.0,
                                        'minimumOrderIncludesDiscount' => false,
                                        'minimumOrderIncludesTax' => false,
                                        'minimumOrderMessage' => 'The minimum order amount is 25.',
                                        'customerReviewEnabled' => true,
                                        'guestReviewEnabled' => false,
                                        'reviewerNameCensored' => true,
                                        'reviewSummary' => 'review_counts',
                                        'compareEnabled' => true,
                                        'wishlistEnabled' => true,
                                        'buyNowEnabled' => true,
                                        'buyNowButtonEnabled' => true,
                                        'imageSearchEnabled' => true,
                                        'socialShareEnabled' => false,
                                        'socialShareProviders' => [],
                                        'socialShareMessage' => null,
                                        'cartSummary' => 'display_number_of_items_in_cart',
                                        'cartPageEnabled' => true,
                                        'miniCartEnabled' => true,
                                        'miniCartOfferInfo' => null,
                                        'relatedProductsLimit' => 4,
                                        'upSellProductsLimit' => 4,
                                        'crossSellProductsLimit' => 4,
                                        'orderNumberPrefix' => null,
                                        'orderNumberLength' => null,
                                        'orderNumberSuffix' => null,
                                        'loginRedirectTo' => 'home',
                                        'headerOfferTitle' => null,
                                        'headerOfferLinkTitle' => null,
                                        'headerOfferLink' => null,
                                        'productsPerPage' => 12,
                                        'listingMode' => 'grid',
                                        'defaultSortBy' => 'name-desc',
                                        'emailVerificationRequired' => false,
                                        'newsletterEnabled' => true,
                                        'socialLoginProviders' => ['google', 'facebook'],
                                        'captchaEnabled' => false,
                                        'taxCartDisplayPrices' => 'excluding_tax',
                                        'taxCartDisplaySubtotal' => 'excluding_tax',
                                        'taxCartDisplayShipping' => 'excluding_tax',
                                        'taxCartShowBreakdown' => false,
                                        'taxOrderDisplayPrices' => 'excluding_tax',
                                        'taxOrderDisplaySubtotal' => 'excluding_tax',
                                        'taxOrderDisplayShipping' => 'excluding_tax',
                                        'gdprEnabled' => false,
                                        'euWithdrawalEnabled' => false,
                                        'adminReorderEnabled' => true,
                                        'backordersEnabled' => false,
                                        'orderNumberGenerator' => null,
                                        'orderMaxRetryAttempts' => 3,
                                        'searchMinQueryLength' => 0,
                                        'searchMaxQueryLength' => 1000,
                                        'categoryView' => 'default',
                                        'breadcrumbsEnabled' => true,
                                        'footerCopyright' => '© 2026 Store. All rights reserved.',
                                        'weightUnit' => 'kgs',
                                        'customCss' => null,
                                        'customJavascript' => null,
                                        'speculationRules' => null,
                                        'sitemapEnabled' => true,
                                        'contactName' => 'Store',
                                        'contactEmail' => 'store@example.com',
                                        'richSnippets' => [
                                            'products' => ['enabled' => false, 'showSku' => false, 'showWeight' => false, 'showCategories' => false, 'showImages' => false, 'showReviews' => false, 'showRatings' => false, 'showOffers' => false],
                                            'categories' => ['enabled' => false, 'showSearchInputField' => false],
                                        ],
                                        'aiImageSearchEnabled' => false,
                                        'aiReviewTranslationEnabled' => false,
                                        'aiCheckoutMessageEnabled' => false,
                                        'captchaSiteKey' => null,
                                        'signupNewsletterEnabled' => true,
                                        'addressCountryRequired' => true,
                                        'addressStateRequired' => true,
                                        'addressPostcodeRequired' => true,
                                        'addressStreetLines' => 1,
                                        'addressAllowedCountries' => ['US', 'IN'],
                                        'taxCalculationBasedOn' => 'shipping_address',
                                        'taxProductPrices' => 'excluding_tax',
                                        'taxShippingPrices' => 'excluding_tax',
                                        'taxShippingCategoryId' => null,
                                        'taxProductCategoryId' => null,
                                        'taxApplyOn' => 'after_discount',
                                        'taxDefaultCountry' => null,
                                        'taxDefaultState' => null,
                                        'taxDefaultPostcode' => null,
                                        'storeInformation' => ['storeName' => 'Store', 'address' => null, 'city' => null, 'state' => null, 'country' => null, 'zipcode' => null, 'vatNumber' => null, 'contact' => null, 'bankDetails' => null],
                                        'gdprAgreementEnabled' => false,
                                        'gdprAgreementLabel' => null,
                                        'gdprAgreementContent' => null,
                                        'cookieConsentEnabled' => false,
                                        'cookieConsentPosition' => 'bottom-left',
                                        'cookieConsentDescription' => null,
                                        'cookieConsentStaticBlockIdentifier' => null,
                                        'cookieConsentCategories' => ['strictly_necessary' => null, 'basic_interaction' => null, 'experience_enhancement' => null, 'measurements' => null, 'targeting_advertising' => null],
                                        'returnWindowDays' => 14,
                                        'returnPolicy' => null,
                                        'returnAllowedFileTypes' => ['png', 'jpg'],
                                        'returnAllowedProductTypes' => ['simple'],
                                        'returnAfterCancelledAllowed' => false,
                                        'returnAfterDeclinedAllowed' => false,
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            resolver: StoreConfigQueryResolver::class,
            description: 'The non-secret store settings a storefront or app needs before the customer logs in, for the current channel and locale (send `X-Channel` and `X-Locale` to read others). Takes no arguments.',
            args: [],
        ),
    ],
)]
class StoreConfig
{
    /**
     * The id.
     */
    #[ApiProperty(identifier: true)]
    public ?string $id = null;

    /**
     * The channel.
     */
    public ?string $channel = null;

    /**
     * The locale.
     */
    public ?string $locale = null;

    /**
     * The guest checkout enabled.
     */
    public ?bool $guest_checkout_enabled = null;

    /**
     * The cart cross sell enabled.
     */
    public ?bool $cart_cross_sell_enabled = null;

    /**
     * The estimate shipping enabled.
     */
    public ?bool $estimate_shipping_enabled = null;

    /**
     * The reorder enabled.
     */
    public ?bool $reorder_enabled = null;

    /**
     * The minimum order enabled.
     */
    public ?bool $minimum_order_enabled = null;

    /**
     * The minimum order amount.
     */
    public ?float $minimum_order_amount = null;

    /**
     * The minimum order includes discount.
     */
    public ?bool $minimum_order_includes_discount = null;

    /**
     * The minimum order includes tax.
     */
    public ?bool $minimum_order_includes_tax = null;

    /**
     * The minimum order message.
     */
    public ?string $minimum_order_message = null;

    /**
     * The customer review enabled.
     */
    public ?bool $customer_review_enabled = null;

    /**
     * The guest review enabled.
     */
    public ?bool $guest_review_enabled = null;

    /**
     * The reviewer name censored.
     */
    public ?bool $reviewer_name_censored = null;

    /**
     * The review summary.
     */
    public ?string $review_summary = null;

    /**
     * The compare enabled.
     */
    public ?bool $compare_enabled = null;

    /**
     * The wishlist enabled.
     */
    public ?bool $wishlist_enabled = null;

    /**
     * The buy now enabled.
     */
    public ?bool $buy_now_enabled = null;

    /**
     * The image search enabled.
     */
    public ?bool $image_search_enabled = null;

    /**
     * The social share enabled.
     */
    public ?bool $social_share_enabled = null;

    /**
     * The products per page.
     */
    public ?int $products_per_page = null;

    /**
     * The listing mode.
     */
    public ?string $listing_mode = null;

    /**
     * The default product sort.
     */
    public ?string $default_sort_by = null;

    /**
     * The email verification required.
     */
    public ?bool $email_verification_required = null;

    /**
     * The newsletter enabled.
     */
    public ?bool $newsletter_enabled = null;

    /**
     * The social login providers enabled for the storefront.
     *
     * @var array<int, string>
     */
    #[ApiProperty(
        writable: false,
        schema: [
            'type' => 'array',
            'items' => ['type' => 'string'],
        ],
    )]
    public ?array $social_login_providers = null;

    /**
     * The captcha enabled.
     */
    public ?bool $captcha_enabled = null;

    /**
     * The tax cart display prices.
     */
    public ?string $tax_cart_display_prices = null;

    /**
     * The tax cart display subtotal.
     */
    public ?string $tax_cart_display_subtotal = null;

    /**
     * The tax cart display shipping.
     */
    public ?string $tax_cart_display_shipping = null;

    /**
     * The tax cart show breakdown.
     */
    public ?bool $tax_cart_show_breakdown = null;

    /**
     * The tax order display prices.
     */
    public ?string $tax_order_display_prices = null;

    /**
     * The tax order display subtotal.
     */
    public ?string $tax_order_display_subtotal = null;

    /**
     * The tax order display shipping.
     */
    public ?string $tax_order_display_shipping = null;

    /**
     * The cart summary shown on the mini cart, item quantity or number of items.
     */
    public ?string $cart_summary = null;

    /**
     * The cart page enabled.
     */
    public ?bool $cart_page_enabled = null;

    /**
     * The mini cart enabled.
     */
    public ?bool $mini_cart_enabled = null;

    /**
     * The offer text shown on the mini cart.
     */
    public ?string $mini_cart_offer_info = null;

    /**
     * The buy now button enabled, the same value as buy now enabled.
     */
    public ?bool $buy_now_button_enabled = null;

    /**
     * The related products limit.
     */
    public ?int $related_products_limit = null;

    /**
     * The up sell products limit.
     */
    public ?int $up_sell_products_limit = null;

    /**
     * The cross sell products limit.
     */
    public ?int $cross_sell_products_limit = null;

    /**
     * The order number prefix.
     */
    public ?string $order_number_prefix = null;

    /**
     * The order number length.
     */
    public ?int $order_number_length = null;

    /**
     * The order number suffix.
     */
    public ?string $order_number_suffix = null;

    /**
     * The page a customer lands on after login, home or account.
     */
    public ?string $login_redirect_to = null;

    /**
     * The header offer title.
     */
    public ?string $header_offer_title = null;

    /**
     * The header offer link title.
     */
    public ?string $header_offer_link_title = null;

    /**
     * The header offer link.
     */
    public ?string $header_offer_link = null;

    /**
     * The message prefilled when a product is shared.
     */
    public ?string $social_share_message = null;

    /**
     * The social networks a product can be shared to, empty when sharing is off.
     *
     * @var array<int, string>
     */
    #[ApiProperty(
        writable: false,
        schema: [
            'type' => 'array',
            'items' => ['type' => 'string'],
        ],
    )]
    public ?array $social_share_providers = null;

    /**
     * The gdpr enabled.
     */
    public ?bool $gdpr_enabled = null;

    /**
     * The eu withdrawal enabled.
     */
    public ?bool $eu_withdrawal_enabled = null;

    /**
     * The admin reorder enabled.
     */
    public ?bool $admin_reorder_enabled = null;

    /**
     * The backorders enabled.
     */
    public ?bool $backorders_enabled = null;

    /**
     * The order number generator class, empty for the default.
     */
    public ?string $order_number_generator = null;

    /**
     * The number of times placing an order is retried.
     */
    public ?int $order_max_retry_attempts = null;

    /**
     * The shortest search query the search engine accepts.
     */
    public ?int $search_min_query_length = null;

    /**
     * The longest search query the search engine accepts.
     */
    public ?int $search_max_query_length = null;

    /**
     * The category page layout, default or sidebar.
     */
    public ?string $category_view = null;

    /**
     * The breadcrumbs enabled.
     */
    public ?bool $breadcrumbs_enabled = null;

    /**
     * The footer copyright text.
     */
    public ?string $footer_copyright = null;

    /**
     * The weight unit, kgs or lbs.
     */
    public ?string $weight_unit = null;

    /**
     * The custom CSS of the store.
     */
    public ?string $custom_css = null;

    /**
     * The custom JavaScript of the store.
     */
    public ?string $custom_javascript = null;

    /**
     * The speculation rules the storefront prints, null when they are off.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(
        writable: false,
        schema: ['type' => 'object', 'nullable' => true, 'additionalProperties' => true],
    )]
    public ?array $speculation_rules = null;

    /**
     * The sitemap enabled.
     */
    public ?bool $sitemap_enabled = null;

    /**
     * The store contact name.
     */
    public ?string $contact_name = null;

    /**
     * The store contact email.
     */
    public ?string $contact_email = null;

    /**
     * Which structured data blocks the storefront prints on product and category pages.
     *
     * @var array<string, array<string, bool>>
     */
    #[ApiProperty(
        writable: false,
        schema: ['type' => 'object', 'additionalProperties' => ['type' => 'object', 'additionalProperties' => ['type' => 'boolean']]],
    )]
    public ?array $rich_snippets = null;

    /**
     * The Magic AI image search enabled.
     */
    public ?bool $ai_image_search_enabled = null;

    /**
     * The Magic AI review translation enabled.
     */
    public ?bool $ai_review_translation_enabled = null;

    /**
     * The Magic AI checkout message enabled.
     */
    public ?bool $ai_checkout_message_enabled = null;

    /**
     * The public captcha site key.
     */
    public ?string $captcha_site_key = null;

    /**
     * The newsletter option on the sign up form enabled.
     */
    public ?bool $signup_newsletter_enabled = null;

    /**
     * The country is required on an address.
     */
    public ?bool $address_country_required = null;

    /**
     * The state is required on an address.
     */
    public ?bool $address_state_required = null;

    /**
     * The postcode is required on an address.
     */
    public ?bool $address_postcode_required = null;

    /**
     * The number of street lines on an address.
     */
    public ?int $address_street_lines = null;

    /**
     * The country codes an address is limited to, empty when every country is allowed.
     */
    #[ApiProperty(
        writable: false,
        schema: [
            'type' => 'array',
            'items' => ['type' => 'string'],
        ],
    )]
    public ?array $address_allowed_countries = null;

    /**
     * The address tax is calculated on: shipping address, billing address or shipping origin.
     */
    public ?string $tax_calculation_based_on = null;

    /**
     * Whether catalog prices include tax.
     */
    public ?string $tax_product_prices = null;

    /**
     * Whether shipping prices include tax.
     */
    public ?string $tax_shipping_prices = null;

    /**
     * The tax category applied to shipping, null when none.
     */
    public ?int $tax_shipping_category_id = null;

    /**
     * The default tax category for products, null when none.
     */
    public ?int $tax_product_category_id = null;

    /**
     * Whether tax is applied before or after the discount.
     */
    public ?string $tax_apply_on = null;

    /**
     * The default country tax is calculated for.
     */
    public ?string $tax_default_country = null;

    /**
     * The default state tax is calculated for.
     */
    public ?string $tax_default_state = null;

    /**
     * The default postcode tax is calculated for.
     */
    public ?string $tax_default_postcode = null;

    /**
     * The store address and contact details printed on customer documents.
     *
     * @var array<string, string|null>
     */
    #[ApiProperty(
        writable: false,
        schema: ['type' => 'object', 'additionalProperties' => ['type' => 'string', 'nullable' => true]],
    )]
    public ?array $store_information = null;

    /**
     * The GDPR agreement on the sign up form enabled.
     */
    public ?bool $gdpr_agreement_enabled = null;

    /**
     * The GDPR agreement label.
     */
    public ?string $gdpr_agreement_label = null;

    /**
     * The GDPR agreement content.
     */
    public ?string $gdpr_agreement_content = null;

    /**
     * The cookie consent notice enabled.
     */
    public ?bool $cookie_consent_enabled = null;

    /**
     * The cookie consent notice position.
     */
    public ?string $cookie_consent_position = null;

    /**
     * The cookie consent notice description.
     */
    public ?string $cookie_consent_description = null;

    /**
     * The static block shown in the cookie consent notice.
     */
    public ?string $cookie_consent_static_block_identifier = null;

    /**
     * The text of each cookie category a customer can accept or refuse.
     *
     * @var array<string, string|null>
     */
    #[ApiProperty(
        writable: false,
        schema: ['type' => 'object', 'additionalProperties' => ['type' => 'string', 'nullable' => true]],
    )]
    public ?array $cookie_consent_categories = null;

    /**
     * The days after delivery a return can be requested.
     */
    public ?int $return_window_days = null;

    /**
     * The return policy text.
     */
    public ?string $return_policy = null;

    /**
     * The file types a return request can attach.
     *
     * @var array<int, string>
     */
    #[ApiProperty(
        writable: false,
        schema: ['type' => 'array', 'items' => ['type' => 'string']],
    )]
    public ?array $return_allowed_file_types = null;

    /**
     * The product types a return request can be raised for.
     *
     * @var array<int, string>
     */
    #[ApiProperty(
        writable: false,
        schema: ['type' => 'array', 'items' => ['type' => 'string']],
    )]
    public ?array $return_allowed_product_types = null;

    /**
     * A new return request is allowed after a cancelled one.
     */
    public ?bool $return_after_cancelled_allowed = null;

    /**
     * A new return request is allowed after a declined one.
     */
    public ?bool $return_after_declined_allowed = null;
}
