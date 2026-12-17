// graphql/queries/cart.queries.ts

export const ADD_PRODUCT_TO_CART = `
  mutation addItemCart($input: addItemCartInput!) {
    addItemCart(input: $input) {
      cart {
        id
        _id
        items {
          edges {
            node {
              id
              productId
              name
              quantity
              price
            }
          }
        }
        couponCode
        grandTotal
        success
        message
      }
    }
  }
`;

export const UPDATE_CART_ITEM = `
  mutation updateItemCart($input: updateItemCartInput!) {
    updateItemCart(input: $input) {
      cart {
        id
        _id
        items {
          edges {
            node {
              id
              productId
              name
              quantity
              price
            }
          }
        }
        grandTotal
        success
        message
      }
    }
  }
`;

export const REMOVE_CART_ITEM = `
  mutation removeItemCart($input: removeItemCartInput!) {
    removeItemCart(input: $input) {
      cart {
        id
        _id
        items {
          edges {
            node {
              id
              productId
              quantity
            }
          }
        }
        grandTotal
        success
        message
      }
    }
  }
`;

// Regression query (2026-05-25): pins the couponCode field on the cart
// query so the bug where it was sourced from the JSON `additional` blob
// instead of the top-level `carts.coupon_code` column can never re-regress.
export const READ_CART_WITH_COUPON = `
  query cartWithCoupon {
    cart {
      id
      _id
      itemsCount
      itemsQty
      cartToken
      isGuest
      couponCode
      success
      message
    }
  }
`;

export const APPLY_COUPON = `
  mutation applyCouponCart($couponCode: String!) {
    applyCouponCart(input: { couponCode: $couponCode }) {
      cart {
        success
        message
        couponCode
        discountAmount
      }
    }
  }
`;

export const REMOVE_COUPON = `
  mutation removeCouponCart {
    removeCouponCart(input: {}) {
      cart {
        id
        couponCode
        grandTotal
        success
        message
      }
    }
  }
`;
