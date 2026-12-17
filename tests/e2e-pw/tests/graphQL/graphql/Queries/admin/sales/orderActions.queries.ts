export const ADMIN_REORDER_MUTATION = `
  mutation adminReorder($orderId: String!) {
    reorderAdminOrder(input: { orderId: $orderId }) {
      adminOrder {
        success
        message
        cartId
      }
    }
  }
`;

export const ADMIN_INVOICE_CREATE_MUTATION = `
  mutation adminInvoiceCreate($orderId: Int!, $items: Iterable!) {
    createAdminInvoice(input: { orderId: $orderId, items: $items }) {
      adminInvoice {
        id
        _id
        state
      }
    }
  }
`;

export const ADMIN_SHIPMENT_CREATE_MUTATION = `
  mutation adminShipmentCreate($orderId: Int!, $source: Int, $items: Iterable!) {
    createAdminShipment(input: { orderId: $orderId, source: $source, items: $items }) {
      adminShipment {
        id
        _id
      }
    }
  }
`;

export const ADMIN_REFUND_CREATE_MUTATION = `
  mutation adminRefundCreate(
    $orderId: Int!
    $items: Iterable!
    $shipping: Float
    $adjustmentRefund: Float
    $adjustmentFee: Float
  ) {
    createAdminRefund(
      input: {
        orderId: $orderId
        items: $items
        shipping: $shipping
        adjustmentRefund: $adjustmentRefund
        adjustmentFee: $adjustmentFee
      }
    ) {
      adminRefund {
        id
        _id
        state
      }
    }
  }
`;

export const ADMIN_REFUND_PREVIEW_MUTATION = `
  mutation adminRefundPreview(
    $orderId: Int!
    $items: Iterable!
    $shipping: Float
    $adjustmentRefund: Float
    $adjustmentFee: Float
  ) {
    previewAdminRefund(
      input: {
        orderId: $orderId
        items: $items
        shipping: $shipping
        adjustmentRefund: $adjustmentRefund
        adjustmentFee: $adjustmentFee
      }
    ) {
      adminRefund {
        grandTotal
        subtotal
        formattedGrandTotal
      }
    }
  }
`;
