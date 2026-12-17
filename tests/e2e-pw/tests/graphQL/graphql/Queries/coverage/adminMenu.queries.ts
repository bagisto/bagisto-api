export const ADMIN_MENU_COVERAGE_QUERY = `
  query adminMenu {
    adminMenu {
      tree
    }
  }
`;

export const ADMIN_PERMISSIONS_COVERAGE_QUERY = `
  query adminPermissions {
    adminPermissions {
      permissionType
      permissions
    }
  }
`;

export const ADMIN_CONFIGURATION_SLUGS_COVERAGE_QUERY = `
  query adminConfigurationSlugs {
    adminConfigurationSlugs {
      slugs
    }
  }
`;

export const ADMIN_CONFIGURATION_SLUGS_UNKNOWN_FIELD_QUERY = `
  query adminConfigurationSlugs {
    adminConfigurationSlugs {
      slugs
      sections
    }
  }
`;
