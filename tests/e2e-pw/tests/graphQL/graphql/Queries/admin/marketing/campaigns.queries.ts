// Admin Marketing — Campaigns GraphQL operations.

export const ADMIN_CAMPAIGN_QUERY = `
  query adminMarketingCampaign($id: ID!) {
    adminMarketingCampaign(id: $id) {
      id _id name subject status marketingTemplate { _id } channel { _id } customerGroup { _id }
    }
  }
`;

export const ADMIN_CAMPAIGN_CREATE_MUTATION = `
  mutation createAdminMarketingCampaign($input: createAdminMarketingCampaignInput!) {
    createAdminMarketingCampaign(input: $input) {
      adminMarketingCampaign { id _id name }
    }
  }
`;

export const ADMIN_CAMPAIGN_UPDATE_MUTATION = `
  mutation updateAdminMarketingCampaign($input: updateAdminMarketingCampaignInput!) {
    updateAdminMarketingCampaign(input: $input) {
      adminMarketingCampaign { id _id name }
    }
  }
`;

// Template helpers (reused for campaign fixtures)
export const ADMIN_TEMPLATE_CREATE_FOR_CAMPAIGN = `
  mutation createAdminMarketingTemplate($input: createAdminMarketingTemplateInput!) {
    createAdminMarketingTemplate(input: $input) {
      adminMarketingTemplate { id _id }
    }
  }
`;

