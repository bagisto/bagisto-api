// Admin Settings — Tax Categories GraphQL operations. No mass-delete.

export const ADMIN_TAX_CATEGORY_CREATE = `
  mutation createAdminSettingsTaxCategory(
    $code: String!, $name: String!, $description: String!, $taxrates: Iterable!
  ) {
    createAdminSettingsTaxCategory(input: {
      code: $code, name: $name, description: $description, taxrates: $taxrates
    }) {
      adminSettingsTaxCategory { id _id code name }
    }
  }
`;

