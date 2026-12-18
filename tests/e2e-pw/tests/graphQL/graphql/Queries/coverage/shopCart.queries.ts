const CART_FIELDS = `
  id
  _id
  customerId
  isGuest
  itemsCount
  itemsQty
  subtotal
  grandTotal
  success
  message
  items {
    edges {
      node {
        id
        _id
        productId
        quantity
      }
    }
  }
`;

export const SHOP_CART_QUERIES = {
  cart: `
    query cart {
      cart {
        ${CART_FIELDS}
      }
    }
  `,

  mergeCart: `
    mutation mergeCart($guestCartToken: String, $cartId: Int) {
      mergeCart(input: { guestCartToken: $guestCartToken, cartId: $cartId }) {
        cart {
          ${CART_FIELDS}
        }
      }
    }
  `,

  removeItemsCart: `
    mutation removeItemsCart($itemIds: Iterable!) {
      removeItemsCart(input: { itemIds: $itemIds }) {
        cart {
          ${CART_FIELDS}
        }
      }
    }
  `,

  moveItemsToWishlistCart: `
    mutation moveItemsToWishlistCart($itemIds: Iterable!, $quantities: Iterable) {
      moveItemsToWishlistCart(input: { itemIds: $itemIds, quantities: $quantities }) {
        cart {
          ${CART_FIELDS}
        }
      }
    }
  `,

  estimateShippingCart: `
    mutation estimateShippingCart($country: String, $state: String, $postcode: String, $shippingMethod: String) {
      estimateShippingCart(
        input: { country: $country, state: $state, postcode: $postcode, shippingMethod: $shippingMethod }
      ) {
        cart {
          ${CART_FIELDS}
        }
      }
    }
  `,

  cartCrossSells: `
    query cartCrossSells($first: Int) {
      cartCrossSells(first: $first) {
        totalCount
        edges {
          node {
            id
            _id
            sku
            name
            price
            formattedPrice
          }
        }
      }
    }
  `,

  checkoutMessage: `
    query checkoutMessage($orderId: Int!) {
      checkoutMessage(orderId: $orderId) {
        message
      }
    }
  `,

  paymentMethods: `
    query paymentMethods {
      paymentMethods {
        id
        method
        title
        description
        isAllowed
      }
    }
  `,

  shippingRates: `
    query shippingRates {
      shippingRates {
        id
        code
        method
        methodTitle
        price
        formattedPrice
        carrier
        carrierTitle
      }
    }
  `,

  initiatePaymentCart: `
    mutation initiatePaymentCart {
      initiatePaymentCart(input: {}) {
        cart {
          success
          cartId
          sessionId
          redirectUrl
          message
        }
      }
    }
  `,

  confirmPaymentCart: `
    mutation confirmPaymentCart($sessionId: String) {
      confirmPaymentCart(input: { sessionId: $sessionId }) {
        cart {
          success
          cartId
          orderId
          message
        }
      }
    }
  `,

  saveAddressCart: `
    mutation saveAddressCart($input: saveAddressCartInput!) {
      saveAddressCart(input: $input) {
        cart {
          id
        }
      }
    }
  `,

  cartAddress: `
    query cartAddress {
      cartAddress {
        id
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
  `,

  createCustomerAddress: `
    mutation createCustomerAddress($input: createCustomerAddressInput!) {
      createCustomerAddress(input: $input) {
        customerAddress {
          addressId
          firstName
          lastName
          address1
          city
          state
          country
          postcode
          phone
          defaultAddress
        }
      }
    }
  `,

  updateCustomerAddress: `
    mutation updateCustomerAddress($input: updateCustomerAddressInput!) {
      updateCustomerAddress(input: $input) {
        customerAddress {
          addressId
          firstName
          city
        }
      }
    }
  `,

  customerAddress: `
    query customerAddress($id: ID!) {
      customerAddress(id: $id) {
        id
        _id
        firstName
        lastName
        address
        city
        postcode
      }
    }
  `,

  deleteCustomerAddress: `
    mutation deleteCustomerAddress($addressId: Int!) {
      deleteCustomerAddress(input: { addressId: $addressId }) {
        customerAddress {
          id
        }
      }
    }
  `,
};
