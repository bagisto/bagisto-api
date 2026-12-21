// Admin Marketing — Cart Rules GraphQL operations.

export const ADMIN_CART_RULE_CREATE_MUTATION = `
  mutation createAdminMarketingCartRule($input: createAdminMarketingCartRuleInput!) {
    createAdminMarketingCartRule(input: $input) {
      adminMarketingCartRule { id _id name status }
    }
  }
`;

