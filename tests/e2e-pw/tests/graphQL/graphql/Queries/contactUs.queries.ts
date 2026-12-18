export const CREATE_CONTACT_US = `
  mutation sendContactMessage($input: sendContactMessageInput!) {
    sendContactMessage(input: $input) {
      contactMessage {
        success
        message
      }
      clientMutationId
    }
  }
`;
