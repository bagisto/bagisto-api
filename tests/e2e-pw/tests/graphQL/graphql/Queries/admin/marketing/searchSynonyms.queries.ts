// Admin Marketing — Search Synonyms GraphQL operations.

export const ADMIN_SEARCH_SYNONYM_QUERY = `
  query adminMarketingSearchSynonym($id: ID!) {
    adminMarketingSearchSynonym(id: $id) {
      id _id name terms
    }
  }
`;

export const ADMIN_SEARCH_SYNONYM_CREATE_MUTATION = `
  mutation createAdminMarketingSearchSynonym($input: createAdminMarketingSearchSynonymInput!) {
    createAdminMarketingSearchSynonym(input: $input) {
      adminMarketingSearchSynonym { id _id name }
    }
  }
`;

export const ADMIN_SEARCH_SYNONYM_UPDATE_MUTATION = `
  mutation updateAdminMarketingSearchSynonym($input: updateAdminMarketingSearchSynonymInput!) {
    updateAdminMarketingSearchSynonym(input: $input) {
      adminMarketingSearchSynonym { id _id name }
    }
  }
`;

