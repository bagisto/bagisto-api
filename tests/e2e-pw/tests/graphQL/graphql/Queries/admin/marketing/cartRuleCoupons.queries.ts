// Admin Marketing — Cart Rule Coupons (sub-resource) GraphQL operations.

// Helper — minimal cart rule create reused by coupon specs.
export const ADMIN_CART_RULE_CREATE_FOR_COUPONS = `
  mutation createAdminMarketingCartRule($input: createAdminMarketingCartRuleInput!) {
    createAdminMarketingCartRule(input: $input) {
      adminMarketingCartRule { id _id }
    }
  }
`;

