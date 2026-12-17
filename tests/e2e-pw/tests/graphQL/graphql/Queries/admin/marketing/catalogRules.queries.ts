// Admin Marketing — Catalog Rules GraphQL operations.

export const ADMIN_CATALOG_RULE_QUERY = `
  query adminMarketingCatalogRule($id: ID!) {
    adminMarketingCatalogRule(id: $id) {
      id _id name description status actionType discountAmount
      channels { edges { node { id _id code name } } }
      customerGroups { edges { node { id _id code name } } }
    }
  }
`;

export const ADMIN_CATALOG_RULE_CREATE_MUTATION = `
  mutation createAdminMarketingCatalogRule($input: createAdminMarketingCatalogRuleInput!) {
    createAdminMarketingCatalogRule(input: $input) {
      adminMarketingCatalogRule { id _id name status actionType discountAmount }
    }
  }
`;

