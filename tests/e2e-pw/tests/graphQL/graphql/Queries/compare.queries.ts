// graphql/queries/compare.queries.ts

export const GET_COMPARE_ITEMS_PAGINATED = `
  query GetCompareItemsPaginated($first: Int, $after: String) {
    compareItems(first: $first, after: $after) {
      edges {
        cursor
        node {
          id
          _id
          product {
            id
            name
            sku
          }
        }
      }
      pageInfo {
        endCursor
        hasNextPage
      }
      totalCount
    }
  }
`;

export const CREATE_COMPARE_ITEM = `
  mutation CreateCompareItem($input: createCompareItemInput!) {
    createCompareItem(input: $input) {
      compareItem {
        id
        _id
        createdAt
      }
      clientMutationId
    }
  }
`;

export const DELETE_COMPARE_ITEM = `
  mutation DeleteCompareItem($input: deleteCompareItemInput!) {
    deleteCompareItem(input: $input) {
      compareItem {
        id
        _id
      }
      clientMutationId
    }
  }
`;

export const DELETE_ALL_COMPARE_ITEMS = `
  mutation DeleteAllCompareItems {
    deleteAllCompareItem(input: {}) {
      compareItem {
        message
        deletedCount
      }
    }
  }
`;
