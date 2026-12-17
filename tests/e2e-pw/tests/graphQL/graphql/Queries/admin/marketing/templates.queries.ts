export const ADMIN_TEMPLATE_QUERY = `
  query adminMarketingTemplate($id: ID!) {
    adminMarketingTemplate(id: $id) {
      id _id name status content
    }
  }
`;

export const ADMIN_TEMPLATE_CREATE_MUTATION = `
  mutation createAdminMarketingTemplate($input: createAdminMarketingTemplateInput!) {
    createAdminMarketingTemplate(input: $input) {
      adminMarketingTemplate { id _id name status }
    }
  }
`;

export const ADMIN_TEMPLATE_UPDATE_MUTATION = `
  mutation updateAdminMarketingTemplate($input: updateAdminMarketingTemplateInput!) {
    updateAdminMarketingTemplate(input: $input) {
      adminMarketingTemplate { id _id name }
    }
  }
`;

