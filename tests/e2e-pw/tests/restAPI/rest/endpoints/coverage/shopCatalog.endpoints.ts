export const SHOP_CATALOG = {
  BUNDLE_OPTION_TRANSLATIONS: '/api/shop/product-bundle-option-translations',
  BUNDLE_OPTION_TRANSLATION: (id: number | string) => `/api/shop/product-bundle-option-translations/${id}`,
  GROUPED_PRODUCT: (id: number | string) => `/api/shop/product-grouped-products/${id}`,
  IMAGE_SEARCHES: '/api/shop/image-searches',
  THEME: '/api/shop/theme',
  CATEGORY_TREES: '/api/shop/categories/tree',
  ADMIN_PRODUCTS: '/api/admin/catalog/products',
  ADMIN_PRODUCT: (id: number | string) => `/api/admin/catalog/products/${id}`,
  ADMIN_CATEGORIES: '/api/admin/catalog/categories',
  ADMIN_CATEGORY: (id: number | string) => `/api/admin/catalog/categories/${id}`,
};
