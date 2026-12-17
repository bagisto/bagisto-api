// Admin Settings — Exchange Rates GraphQL operations.

export const ADMIN_EXCHANGE_RATE_CREATE = `
  mutation createAdminSettingsExchangeRate($targetCurrency: Int!, $rate: Float!) {
    createAdminSettingsExchangeRate(input: { targetCurrency: $targetCurrency, rate: $rate }) {
      adminSettingsExchangeRate { id _id targetCurrency rate }
    }
  }
`;

export const ADMIN_EXCHANGE_RATE_UPDATE = `
  mutation updateAdminSettingsExchangeRate($id: ID!, $rate: Float) {
    updateAdminSettingsExchangeRate(input: { id: $id, rate: $rate }) {
      adminSettingsExchangeRate { id _id rate }
    }
  }
`;

