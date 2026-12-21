// Admin Settings — Currencies GraphQL operations.
// Verified via introspection 2026-05-26.

export const ADMIN_CURRENCY_CREATE = `
  mutation createAdminSettingsCurrency($code: String!, $name: String!, $symbol: String, $decimal: Int) {
    createAdminSettingsCurrency(input: { code: $code, name: $name, symbol: $symbol, decimal: $decimal }) {
      adminSettingsCurrency { id _id code name symbol }
    }
  }
`;

export const ADMIN_CURRENCY_UPDATE = `
  mutation updateAdminSettingsCurrency($id: ID!, $name: String) {
    updateAdminSettingsCurrency(input: { id: $id, name: $name }) {
      adminSettingsCurrency { id _id code name }
    }
  }
`;

export const ADMIN_CURRENCY_DELETE = `
  mutation deleteAdminSettingsCurrency($id: ID!) {
    deleteAdminSettingsCurrency(input: { id: $id }) { adminSettingsCurrency { id } }
  }
`;

