// rest/endpoints/endpoints.ts

export const ENDPOINTS = {
  // ── ATTRIBUTES ──────────────────────────────────────────────
  ATTRIBUTES: '/api/shop/attributes',
  ATTRIBUTE: (id: number | string) => `/api/shop/attributes/${id}`,
  ATTRIBUTE_OPTIONS: '/api/shop/attribute-options',
  ATTRIBUTE_OPTION: (id: number | string) => `/api/shop/attribute-options/${id}`,
  ATTRIBUTE_TRANSLATIONS: '/api/shop/attribute-translations',
  ATTRIBUTE_TRANSLATION: (id: number | string) => `/api/shop/attribute-translations/${id}`,

  // ── PRODUCTS ────────────────────────────────────────────────
  PRODUCTS: '/api/shop/products',
  PRODUCT: (id: number | string) => `/api/shop/products/${id}`,
  PRODUCT_SEARCH: '/api/shop/products',
  PRODUCT_IMAGES: (id: number | string) => `/api/shop/products/${id}/images`,
  PRODUCT_IMAGE: (id: number | string) => `/api/shop/product-images/${id}`,
  ALL_PRODUCT_IMAGES: '/api/shop/product-images',
  PRODUCT_VIDEOS: (id: number | string) => `/api/shop/products/${id}/videos`,
  PRODUCT_VIDEO: (id: number | string) => `/api/shop/product-videos/${id}`,
  ALL_PRODUCT_VIDEOS: '/api/shop/product-videos',
  PRODUCT_GROUP_PRICES: (id: number | string) => `/api/shop/products/${id}/customer-group-prices`,
  CUSTOMER_GROUP_PRICE: (id: number | string) => `/api/shop/customer-group-prices/${id}`,
  PRODUCT_CUSTOMIZABLE_OPTIONS: (id: number | string) => `/api/shop/products/${id}/customizable-options`,
  PRODUCT_CUSTOMIZABLE_OPTION: (id: number | string) => `/api/shop/product-customizable-options/${id}`,
  PRODUCT_CUSTOMIZABLE_OPTION_PRICES: '/api/shop/product-customizable-option-prices',
  PRODUCT_CUSTOMIZABLE_OPTION_TRANSLATIONS: '/api/shop/product-customizable-option-translations',
  PRODUCT_ATTRIBUTE_VALUES: (id: number | string) => `/api/shop/products/${id}/attribute-values`,
  PRODUCT_REVIEWS: (id: number | string) => `/api/shop/products/${id}/reviews`,
  REVIEWS: '/api/shop/reviews',
  REVIEW: (id: number | string) => `/api/shop/reviews/${id}`,
  PRODUCT_REVIEW: (productId: number | string, reviewId: number | string) => `/api/shop/products/${productId}/reviews/${reviewId}`,

  // ── PRODUCT TYPES ───────────────────────────────────────────
  PRODUCT_VARIANTS: (id: number | string) => `/api/shop/products/${id}/variants`,
  BOOKING_PRODUCTS: (id: number | string) => `/api/shop/products/${id}/booking-products`,
  BOOKING_PRODUCT: (id: number | string) => `/api/shop/booking-products/${id}`,
  BOOKING_DEFAULT_SLOTS: (id: number | string) => `/api/shop/booking-product-default-slots/${id}`,
  BOOKING_APPOINTMENT_SLOTS: (id: number | string) => `/api/shop/booking-product-appointment-slots/${id}`,
  BOOKING_RENTAL_SLOTS: (id: number | string) => `/api/shop/booking-product-rental-slots/${id}`,
  BOOKING_TABLE_SLOTS: (id: number | string) => `/api/shop/booking-product-table-slots/${id}`,
  BOOKING_EVENT_TICKETS: (id: number | string) => `/api/shop/booking-product-event-tickets/${id}`,
  BOOKING_SLOTS: '/api/shop/booking-slots',
  PRODUCT_BUNDLE_OPTIONS: (id: number | string) => `/api/shop/products/${id}/bundle-options`,
  PRODUCT_BUNDLE_OPTION: (id: number | string) => `/api/shop/product-bundle-options/${id}`,
  ALL_BUNDLE_OPTION_PRODUCTS: '/api/shop/product-bundle-option-products',
  PRODUCT_GROUPED_PRODUCTS: (id: number | string) => `/api/shop/products/${id}/grouped-products`,
  PRODUCT_DOWNLOADABLE_LINKS: (id: number | string) => `/api/shop/products/${id}/downloadable-links`,
  PRODUCT_DOWNLOADABLE_SAMPLES: (id: number | string) => `/api/shop/products/${id}/downloadable-samples`,

  // ── CATEGORIES ──────────────────────────────────────────────
  CATEGORIES: '/api/shop/categories',
  CATEGORY: (id: number | string) => `/api/shop/categories/${id}`,
  CATEGORY_TREE: '/api/shop/categories/tree',
  CATEGORY_TRANSLATIONS: '/api/shop/category-translations',
  CATEGORY_TRANSLATION: (id: number | string) => `/api/shop/category-translations/${id}`,

  // ── CART ────────────────────────────────────────────────────
  CART: '/api/shop/cart',
  CART_ITEMS: '/api/shop/cart/items',
  CART_ITEM: (id: number | string) => `/api/shop/cart/items/${id}`,
  CART_ITEMS_MASS_DELETE: '/api/shop/cart/items/mass-delete',
  CART_ITEMS_MOVE_TO_WISHLIST: '/api/shop/cart/items/move-to-wishlist',
  CART_COUPON: '/api/shop/cart/coupon',
  CART_MERGE: '/api/shop/cart/merge',
  CART_ESTIMATE_SHIPPING: '/api/shop/cart/estimate-shipping',

  // ── CHECKOUT ────────────────────────────────────────────────
  CART_ADDRESSES: '/api/shop/cart/addresses',
  CART_SHIPPING_METHODS: '/api/shop/cart/shipping-methods',
  CART_PAYMENT_METHODS: '/api/shop/cart/payment-methods',
  CART_PLACE_ORDER: '/api/shop/cart/place-order',
  CART_PAYMENTS_INITIATE: '/api/shop/cart/payments/initiate',
  CART_PAYMENTS_CONFIRM: '/api/shop/cart/payments/confirm',

// ── CUSTOMERS ───────────────────────────────────────────────
  CUSTOMER_REGISTER: '/api/shop/customers',
  CUSTOMER_LOGIN: '/api/shop/customer/login',
  CUSTOMER_LOGOUT: '/api/shop/customers/logout',
  CUSTOMER_VERIFY_TOKEN: '/api/shop/customers/verify-token',
  CUSTOMER_FORGOT_PASSWORD: '/api/shop/customers/forgot-password',
  CUSTOMER_RESET_PASSWORD: '/api/shop/customers/reset-password',
  CUSTOMER_PROFILE: '/api/shop/customer/profile',
  CUSTOMER_DELETE_ACCOUNT: '/api/shop/customers/profile',
  CUSTOMER_ADDRESSES: '/api/shop/customers/addresses',
  CUSTOMER_ADDRESS: (id: number | string) => `/api/shop/customer-addresses/${id}`,
  CUSTOMER_ADDRESS_CREATE: '/api/shop/customer-addresses',
  CUSTOMER_ORDERS: '/api/shop/customer-orders',
  CUSTOMER_ORDER: (id: number | string) => `/api/shop/customer-orders/${id}`,
  CUSTOMER_DOWNLOADABLE_PRODUCTS: '/api/shop/customer-downloadable-products',
  CUSTOMER_DOWNLOADABLE_PRODUCT: (id: number | string) => `/api/shop/customer-downloadable-products/${id}`,
  CUSTOMER_INVOICES: '/api/shop/customer-invoices',
  CUSTOMER_INVOICE: (id: number | string) => `/api/shop/customer-invoices/${id}`,
  CUSTOMER_INVOICE_PDF: (id: number | string) => `/api/shop/customer-invoices/${id}/pdf`,
  CUSTOMER_REVIEWS: '/api/shop/customer-reviews',
  CUSTOMER_REVIEW: (id: number | string) => `/api/shop/customer-reviews/${id}`,

  // ── CUSTOMIZABLE OPTION FILES ───────────────────────────────
  CUSTOMIZABLE_OPTION_FILE_UPLOAD: '/api/shop/customizable-option-files',
  MUTATIONS_CREATE_CART: '/api/mutations/create-cart',
  MUTATIONS_ADD_TO_CART: '/api/mutations/add-to-cart',
  CART_CREATE_ALT: '/api/carts',
  CART_ITEM: (id: number | string) => `/api/cart_items/${id}`,

  // ── COUNTRIES ───────────────────────────────────────────────
  COUNTRIES: '/api/shop/countries',
  COUNTRY: (id: number | string) => `/api/shop/countries/${id}`,
  COUNTRY_STATES_NESTED: (id: number | string) => `/api/shop/countries/${id}/states`,
  COUNTRY_STATES: '/api/shop/countries/states',
  COUNTRY_STATE: (id: number | string) => `/api/shop/country-states/${id}`,

  // ── CHANNELS ────────────────────────────────────────────────
  CHANNELS: '/api/shop/channels',
  CHANNEL: (id: number | string) => `/api/shop/channels/${id}`,
  CHANNEL_TRANSLATIONS: '/api/shop/channel-translations',
  CHANNEL_TRANSLATION: (id: number | string) => `/api/shop/channel-translations/${id}`,

  // ── LOCALES ─────────────────────────────────────────────────
  LOCALES: '/api/shop/locales',
  LOCALE: (id: number | string) => `/api/shop/locales/${id}`,

  // ── CMS PAGES ───────────────────────────────────────────────
  CMS_PAGES: '/api/shop/cms-pages',

  // ── THEME + SECTIONS ────────────────────────────────────────
  THEME: '/api/shop/theme',
  SECTIONS: '/api/shop/sections',

  // ── STORE CONFIG ────────────────────────────────────────────
  STORE_CONFIG: '/api/shop/store-config',
  SECTION: (id: number | string) => `/api/shop/sections/${id}`,

  // ── SHOP DOCS ───────────────────────────────────────────────
  SHOP_DOCS: '/api/shop/shop-docs',

  // ── CONTACT US ──────────────────────────────────────────────
  CONTACT_US: '/api/shop/contact-us',

  // ── NEWSLETTER ──────────────────────────────────────────────
  NEWSLETTER_SUBSCRIBE: '/api/shop/newsletters',

  // ── CMS PAGES ───────────────────────────────────────────────
  CMS_PAGE: (id: number | string) => `/api/shop/cms-pages/${id}`,

  // ── CURRENCIES ──────────────────────────────────────────────
  CURRENCIES: '/api/shop/currencies',
  CURRENCY: (id: number | string) => `/api/shop/currencies/${id}`,

  // ── DEFAULT CHANNEL ─────────────────────────────────────────
  DEFAULT_CHANNEL: '/api/shop/default-channel',

  // ── CUSTOMER ORDER ACTIONS ──────────────────────────────────
  CANCEL_ORDER: (id: number | string) => `/api/shop/customer-orders/${id}/cancel`,
  REORDER_ORDER: (id: number | string) => `/api/shop/customer-orders/${id}/reorder`,

  // ── ADMIN ───────────────────────────────────────────────────
  // W0 — Authentication
  ADMIN_LOGIN: '/api/admin/login',
  ADMIN_LOGOUT: '/api/admin/logout',
  ADMIN_PROFILE: '/api/admin/account',
  ADMIN_PROFILE_UPDATE: '/api/admin/update',
  ADMIN_FORGOT_PASSWORD: '/api/admin/forgot-password',

  // W0 — Dashboard
  ADMIN_DASHBOARD_STATS: '/api/admin/dashboard/stats',

  // W0 — Reporting
  ADMIN_REPORTING_STATS: '/api/admin/reporting/stats',
  ADMIN_REPORTING_SALES: '/api/admin/reporting/sales',
  ADMIN_REPORTING_CUSTOMERS: '/api/admin/reporting/customers',
  ADMIN_REPORTING_PRODUCTS: '/api/admin/reporting/products',
};