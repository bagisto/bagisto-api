export const GET_CHECKOUT_ADDRESSES = `
  query cartAddress {
    cartAddress {
      id
      _id
      cartToken
      customerId
      billingFirstName
      billingLastName
      billingEmail
      billingAddress
      billingCity
      billingState
      billingCountry
      billingPostcode
      billingPhoneNumber
      shippingFirstName
      shippingLastName
      shippingCity
      success
      message
    }
  }
`;

export const READ_CHECKOUT_ADDRESS = `
  query cartAddress {
    cartAddress {
      id
      cartToken
      customerId
      billingFirstName
      billingLastName
      billingEmail
      billingAddress
      billingCity
      billingState
      billingCountry
      billingPostcode
      billingPhoneNumber
      shippingFirstName
      shippingCity
      success
    }
  }
`;
