// graphql/Queries/defaultChannel.queries.ts
//
// The DefaultChannel resource declares an item Query without arguments,
// exposed in the schema as `defaultChannel`.

export const GET_DEFAULT_CHANNEL = `
  query getDefaultChannel {
    defaultChannel {
      id
      _id
      code
      name
      description
      theme
      hostname
      logoUrl
      faviconUrl
      timezone
      isMaintenanceOn
      rootCategoryId
      defaultLocaleId
      baseCurrencyId
      createdAt
      updatedAt
    }
  }
`;

export const GET_DEFAULT_CHANNEL_MINIMAL = `
  query getDefaultChannelMinimal {
    defaultChannel {
      id
      code
      name
    }
  }
`;
