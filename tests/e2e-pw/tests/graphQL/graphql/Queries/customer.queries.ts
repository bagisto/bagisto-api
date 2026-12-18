// tests/graphql/Queries/customer.queries.ts

// Get Customer Orders - Filter by Status
export const GET_CUSTOMER_ORDERS_BY_STATUS = `
  query GetPendingOrders($first: Int, $status: String) {
    customerOrders(first: $first, status: $status) {
      edges {
        cursor
        node {
          _id
          incrementId
          status
          grandTotal
          createdAt
        }
      }
      totalCount
    }
  }
`;

// Get Customer Orders - Forward Pagination
export const GET_CUSTOMER_ORDERS_PAGINATED = `
  query GetNextPage($first: Int, $after: String) {
    customerOrders(first: $first, after: $after) {
      edges {
        cursor
        node {
          _id
          incrementId
          status
          grandTotal
          createdAt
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

export const CREATE_LOGOUT = `
  mutation deleteCurrentCustomerSession($deviceToken: String) {
    deleteCurrentCustomerSession(input: { deviceToken: $deviceToken }) {
      customerSession {
        success
        message
      }
    }
  }
`;

export const CREATE_CUSTOMER = `
  mutation registerCustomer($input: createCustomerInput!) {
    createCustomer(input: $input) {
      customer {
        id
        _id
        token
        email
        firstName
        lastName
        phone
        status
      }
    }
  }
`;

export const CREATE_VERIFY_TOKEN = `
  mutation verifyCustomerSession {
    verifyCustomerSession(input: {}) {
      customerSession {
        isValid
        message
      }
    }
  }
`;

export const CREATE_FORGOT_PASSWORD = `
  mutation requestResetCustomerPassword($email: String!) {
    requestResetCustomerPassword(input: { email: $email }) {
      customerPassword {
        success
        message
      }
    }
  }
`;

export const CREATE_CUSTOMER_PROFILE_UPDATE = `
  mutation updateCustomerProfile($input: updateCustomerProfileInput!) {
    updateCustomerProfile(input: $input) {
      customerProfile {
        id
      }
    }
  }
`;

export const CREATE_CUSTOMER_PROFILE_DELETE = `
  mutation deleteCustomerProfile {
    deleteCustomerProfile(input: {}) {
      customerProfile {
        id
      }
    }
  }
`;

export const CREATE_CANCEL_ORDER = `
  mutation CreateCancelOrder($input: cancelCustomerOrderInput!) {
    cancelCustomerOrder(input: $input) {
      customerOrder {
        success
        message
        orderId
        status
      }
    }
  }
`;

export const CREATE_REORDER_ORDER = `
  mutation CreateReorderOrder($input: reorderCustomerOrderInput!) {
    reorderCustomerOrder(input: $input) {
      customerOrder {
        success
        message
        orderId
        itemsAddedCount
      }
    }
  }
`;

