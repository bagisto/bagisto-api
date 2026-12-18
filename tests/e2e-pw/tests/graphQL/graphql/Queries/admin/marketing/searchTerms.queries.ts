// Admin Marketing — Search Terms GraphQL operations.
// No create — entries are recorded by storefront search.

export const ADMIN_SEARCH_TERM_QUERY = `
  query adminMarketingSearchTerm($id: ID!) {
    adminMarketingSearchTerm(id: $id) {
      id _id term results uses redirectUrl
    }
  }
`;

export const ADMIN_SEARCH_TERM_UPDATE_MUTATION = `
  mutation updateAdminMarketingSearchTerm($input: updateAdminMarketingSearchTermInput!) {
    updateAdminMarketingSearchTerm(input: $input) {
      adminMarketingSearchTerm { id _id term }
    }
  }
`;

