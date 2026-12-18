// Admin Settings — Locales GraphQL operations.

export const ADMIN_LOCALE_DETAIL = `
  query adminSettingsLocale($id: ID!) {
    adminSettingsLocale(id: $id) { id _id code name direction }
  }
`;

export const ADMIN_LOCALE_CREATE = `
  mutation createAdminSettingsLocale($code: String!, $name: String!, $direction: String!) {
    createAdminSettingsLocale(input: { code: $code, name: $name, direction: $direction }) {
      adminSettingsLocale { id _id code name direction }
    }
  }
`;

export const ADMIN_LOCALE_UPDATE = `
  mutation updateAdminSettingsLocale($id: ID!, $name: String) {
    updateAdminSettingsLocale(input: { id: $id, name: $name }) {
      adminSettingsLocale { id _id name }
    }
  }
`;

