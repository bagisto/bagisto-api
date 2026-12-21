export const GET_BOOKING_SLOTS = `
  query getBookingSlots($id: Int!, $date: String!) {
    bookingSlots(id: $id, date: $date) {
      id
      slotId
      from
      to
      timestamp
      qty
    }
  }
`;

