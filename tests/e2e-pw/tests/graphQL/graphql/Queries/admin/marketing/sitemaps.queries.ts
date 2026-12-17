// Admin Marketing — Sitemaps GraphQL operations.

export const ADMIN_SITEMAP_QUERY = `
  query adminMarketingSitemap($id: ID!) {
    adminMarketingSitemap(id: $id) {
      id _id fileName path generatedAt
    }
  }
`;

export const ADMIN_SITEMAP_CREATE_MUTATION = `
  mutation createAdminMarketingSitemap($input: createAdminMarketingSitemapInput!) {
    createAdminMarketingSitemap(input: $input) {
      adminMarketingSitemap { id _id fileName path }
    }
  }
`;

export const ADMIN_SITEMAP_UPDATE_MUTATION = `
  mutation updateAdminMarketingSitemap($input: updateAdminMarketingSitemapInput!) {
    updateAdminMarketingSitemap(input: $input) {
      adminMarketingSitemap { id _id fileName }
    }
  }
`;

