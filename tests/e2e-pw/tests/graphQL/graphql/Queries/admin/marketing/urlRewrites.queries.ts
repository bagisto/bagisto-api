// Admin Marketing — URL Rewrites GraphQL operations.

export const ADMIN_URL_REWRITE_QUERY = `
  query adminMarketingUrlRewrite($id: ID!) {
    adminMarketingUrlRewrite(id: $id) {
      id _id entityType requestPath targetPath redirectType locale
    }
  }
`;

export const ADMIN_URL_REWRITE_CREATE_MUTATION = `
  mutation createAdminMarketingUrlRewrite($input: createAdminMarketingUrlRewriteInput!) {
    createAdminMarketingUrlRewrite(input: $input) {
      adminMarketingUrlRewrite { id _id entityType requestPath }
    }
  }
`;

export const ADMIN_URL_REWRITE_UPDATE_MUTATION = `
  mutation updateAdminMarketingUrlRewrite($input: updateAdminMarketingUrlRewriteInput!) {
    updateAdminMarketingUrlRewrite(input: $input) {
      adminMarketingUrlRewrite { id _id redirectType }
    }
  }
`;

