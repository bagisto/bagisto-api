export const ADMIN_SETTINGS_EXCHANGE_RATE_UPDATE_RATES_MUTATION = `
  mutation updateRates($input: updateRatesAdminSettingsExchangeRateInput!) {
    updateRatesAdminSettingsExchangeRate(input: $input) {
      adminSettingsExchangeRate {
        success
        updated
        message
      }
    }
  }
`;

export const ADMIN_SETTINGS_USER_DELETE_SELF_MUTATION = `
  mutation deleteSelf($input: deleteAdminAccountInput!) {
    deleteAdminAccount(input: $input) {
      adminAccount {
        id
      }
    }
  }
`;

export const ADMIN_PROFILE_QUERY = `
  query adminAccount {
    adminAccount {
      id
      email
    }
  }
`;

export const ADMIN_SETTINGS_DATA_TRANSFER_IMPORT_CREATE_MUTATION = `
  mutation createImport($input: createAdminSettingsDataTransferImportInput!) {
    createAdminSettingsDataTransferImport(input: $input) {
      adminSettingsDataTransferImport {
        _id
      }
    }
  }
`;

const IMPORT_FIELDS = `
  _id
  code
  action
  state
  processedRowsCount
  invalidRowsCount
  errorsCount
  isValid
  success
  stats
`;

export const ADMIN_SETTINGS_DATA_TRANSFER_IMPORT_VALIDATE_MUTATION = `
  mutation validateImport($input: validateAdminSettingsDataTransferImportInput!) {
    validateAdminSettingsDataTransferImport(input: $input) {
      adminSettingsDataTransferImport {
        ${IMPORT_FIELDS}
      }
    }
  }
`;

export const ADMIN_SETTINGS_DATA_TRANSFER_IMPORT_START_MUTATION = `
  mutation startImport($input: startAdminSettingsDataTransferImportInput!) {
    startAdminSettingsDataTransferImport(input: $input) {
      adminSettingsDataTransferImport {
        ${IMPORT_FIELDS}
      }
    }
  }
`;

export const ADMIN_SETTINGS_DATA_TRANSFER_IMPORT_LINK_MUTATION = `
  mutation linkImport($input: linkAdminSettingsDataTransferImportInput!) {
    linkAdminSettingsDataTransferImport(input: $input) {
      adminSettingsDataTransferImport {
        ${IMPORT_FIELDS}
      }
    }
  }
`;

export const ADMIN_SETTINGS_DATA_TRANSFER_IMPORT_INDEX_MUTATION = `
  mutation indexImport($input: indexAdminSettingsDataTransferImportInput!) {
    indexAdminSettingsDataTransferImport(input: $input) {
      adminSettingsDataTransferImport {
        ${IMPORT_FIELDS}
      }
    }
  }
`;

export const ADMIN_SETTINGS_DATA_TRANSFER_IMPORT_STATS_QUERY = `
  query importStats($id: ID!) {
    adminSettingsDataTransferImportStats(id: $id) {
      ${IMPORT_FIELDS}
    }
  }
`;
