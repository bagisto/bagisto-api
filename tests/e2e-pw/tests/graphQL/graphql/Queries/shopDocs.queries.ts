export const SHOP_DOCS_QUERIES = {
  getChannels: `
    query getChannels($first: Int, $after: String) {
      channels(first: $first, after: $after) {
        edges {
          node {
            id
            _id
            code
            hostname
            timezone
          }
          cursor
        }
        pageInfo {
          endCursor
          hasNextPage
        }
        totalCount
      }
    }
  `,
  getChannel: `
    query getChannelByID($id: ID!) {
      channel(id: $id) {
        id
        _id
        code
        hostname
        timezone
      }
    }
  `,
  getCurrencies: `
    query allCurrency($first: Int, $after: String) {
      currencies(first: $first, after: $after) {
        edges {
          node {
            id
            _id
            code
            name
            symbol
          }
        }
        pageInfo {
          hasNextPage
          endCursor
        }
      }
    }
  `,
  getCurrency: `
    query getCurrencyByID($id: ID!) {
      currency(id: $id) {
        id
        _id
        code
        name
        symbol
      }
    }
  `,
  getLocales: `
    query getLocales($first: Int, $after: String) {
      locales(first: $first, after: $after) {
        edges {
          node {
            id
            _id
            code
            name
            direction
          }
        }
        pageInfo {
          hasNextPage
          endCursor
        }
      }
    }
  `,
  getLocale: `
    query getSingleLocale($id: ID!) {
      locale(id: $id) {
        id
        _id
        code
        name
        direction
      }
    }
  `,
  getPages: `
    query getCmsPagesDetails($first: Int, $after: String) {
      pages(first: $first, after: $after) {
        edges {
          node {
            id
            _id
            layout
            translation {
              pageTitle
              urlKey
            }
          }
          cursor
        }
        pageInfo {
          endCursor
          hasNextPage
        }
      }
    }
  `,
  getPage: `
    query getCmsPageDetail($id: ID!) {
      page(id: $id) {
        id
        _id
        layout
        translation {
          pageTitle
          urlKey
          locale
        }
      }
    }
  `,
  getProducts: `
    query getProductsSorted($first: Int) {
      products(reverse: false, sortKey: "TITLE", first: $first) {
        edges {
          node {
            id
            name
            sku
            price
          }
          cursor
        }
        totalCount
      }
    }
  `,
  getProductReviews: `
    query productReviews($first: Int, $after: String) {
      productReviews(first: $first, after: $after) {
        edges {
          node {
            id
            _id
            name
            title
            rating
            comment
            status
          }
          cursor
        }
        pageInfo {
          hasNextPage
          endCursor
        }
        totalCount
      }
    }
  `,
  cart: `
    query cart {
      cart {
        id
        _id
        itemsCount
        itemsQty
        cartToken
        isGuest
        success
        message
      }
    }
  `,
  getCompareItems: `
    query getCompareItems {
      compareItems {
        edges {
          node {
            id
            _id
          }
        }
        totalCount
      }
    }
  `,
  getCompareItem: `
    query getCompareItem($id: ID!) {
      compareItem(id: $id) {
        id
        _id
      }
    }
  `,
  getCustomerProfile: `
    query getCustomerProfile {
      customerProfile {
        id
        firstName
        lastName
        email
      }
    }
  `,
  getCustomerOrders: `
    query GetCustomerOrders($first: Int, $after: String) {
      customerOrders(first: $first, after: $after) {
        edges {
          cursor
          node {
            id
            _id
            incrementId
            status
          }
        }
        pageInfo {
          endCursor
          hasNextPage
        }
        totalCount
      }
    }
  `,
  getCustomerOrder: `
    query GetCustomerOrder($id: ID!) {
      customerOrder(id: $id) {
        id
        _id
        incrementId
        status
      }
    }
  `,
} as const;
