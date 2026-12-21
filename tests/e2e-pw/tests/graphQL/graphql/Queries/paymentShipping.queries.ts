export const SET_CHECKOUT_ADDRESS = `
  mutation saveAddressCart($input: saveAddressCartInput!) {
    saveAddressCart(input: $input) {
      cart {
        success
        message
        _id
        billingAddress
        billingCity
        billingCountry
        billingState
        billingPostcode
      }
    }
  }
`;

export const PLACE_ORDER = `
  mutation placeOrderCart {
    placeOrderCart(input: {}) {
      cart {
        id
        orderId
      }
    }
  }
`;
