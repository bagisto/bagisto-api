export const GET_CUSTOMER_ADDRESSES = `
  query customerAddresses($first: Int, $after: String) {
    customerAddresses(first: $first, after: $after) {
      edges {
        cursor
        node {
          id
          _id
          addressType
          companyName
          name
          firstName
          lastName
          email
          address
          city
          state
          country
          postcode
          phone
          vatId
          defaultAddress
          useForShipping
          additional
          createdAt
          updatedAt
        }
      }
      pageInfo {
        hasNextPage
        hasPreviousPage
        startCursor
        endCursor
      }
      totalCount
    }
  }
`;

export const GET_CUSTOMER_ADDRESSES_PAGINATED = `
  query getCustomerAddressesPaginated($first: Int, $after: String) {
    customerAddresses(first: $first, after: $after) {
      edges {
        cursor
        node {
          _id
          firstName
          lastName
          address
          city
          state
          country
          postcode
          defaultAddress
        }
      }
      pageInfo {
        hasNextPage
        endCursor
      }
      totalCount
    }
  }
`;

export const GET_CUSTOMER_ADDRESSES_MINIMAL = `
  query getCustomerAddressesMinimal($first: Int) {
    customerAddresses(first: $first) {
      edges {
        node {
          id
          name
          address
          city
          country
          postcode
        }
      }
      totalCount
    }
  }
`;

export const GET_CUSTOMER_ADDRESSES_WITH_COMPANY = `
  query getCustomerAddressesWithCompany($first: Int) {
    customerAddresses(first: $first) {
      edges {
        node {
          id
          companyName
          vatId
          firstName
          lastName
          email
          phone
          address
          city
          state
          country
          postcode
        }
      }
      totalCount
    }
  }
`;

export const CREATE_CUSTOMER_ADDRESS = `
  mutation createCustomerAddress($input: createCustomerAddressInput!) {
    createCustomerAddress(input: $input) {
      customerAddress {
        id
        addressId
        firstName
        lastName
        email
        phone
        address1
        address2
        city
        state
        country
        postcode
        defaultAddress
      }
    }
  }
`;

export const UPDATE_CUSTOMER_ADDRESS = `
  mutation updateCustomerAddress($input: updateCustomerAddressInput!) {
    updateCustomerAddress(input: $input) {
      customerAddress {
        id
        addressId
        firstName
        lastName
        email
        phone
        address1
        address2
        city
        state
        country
        postcode
        defaultAddress
      }
    }
  }
`;

export const CREATE_CUSTOMER_ADDRESS_WITH_COMPANY = `
  mutation createCustomerAddress($input: createCustomerAddressInput!) {
    createCustomerAddress(input: $input) {
      customerAddress {
        id
        addressId
        companyName
        firstName
        lastName
        email
        phone
        address1
        city
        state
        country
        postcode
      }
    }
  }
`;

export const UPDATE_CUSTOMER_ADDRESS_WITH_COMPANY = `
  mutation updateCustomerAddress($input: updateCustomerAddressInput!) {
    updateCustomerAddress(input: $input) {
      customerAddress {
        id
        addressId
        companyName
        firstName
        lastName
        email
        phone
        address1
        city
        state
        country
        postcode
      }
    }
  }
`;

