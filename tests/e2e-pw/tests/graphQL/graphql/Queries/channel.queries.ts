// graphql/queries/channel.queries.ts

export const GET_ALL_CHANNELS_COMPLETE = `
  query GetAllChannelsComplete($first: Int, $after: String) {
    channels(first: $first, after: $after) {
      edges {
        cursor
        node {
          id
          _id
          code
          timezone
          theme
          hostname
          logo
          favicon
          isMaintenanceOn
          createdAt
          updatedAt
          logoUrl
          faviconUrl
          translation {
            id
            _id
            channelId
            locale
            name
            description
            maintenanceModeText
          }
          translations {
            edges {
              node {
                id
                _id
                channelId
                locale
                name
                description
                maintenanceModeText
              }
              cursor
            }
            pageInfo {
              endCursor
              startCursor
              hasNextPage
              hasPreviousPage
            }
            totalCount
          }
        }
      }
      pageInfo {
        endCursor
        startCursor
        hasNextPage
        hasPreviousPage
      }
      totalCount
    }
  }
`;

export const GET_CHANNEL_COMPLETE = `
  query GetChannelComplete($id: ID!) {
    channel(id: $id) {
      id
      _id
      code
      timezone
      theme
      hostname
      logo
      favicon
      isMaintenanceOn
      createdAt
      updatedAt
      logoUrl
      faviconUrl
      translation {
        id
        _id
        channelId
        locale
        name
        description
        maintenanceModeText
      }
      translations {
        edges {
          node {
            id
            _id
            channelId
            locale
            name
            description
            maintenanceModeText
          }
          cursor
        }
        pageInfo {
          endCursor
          startCursor
          hasNextPage
          hasPreviousPage
        }
        totalCount
      }
    }
  }
`;
