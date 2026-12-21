// Admin Settings — Channels GraphQL operations.

export const ADMIN_CHANNEL_UPDATE = `
  mutation updateAdminSettingsChannel($id: ID!, $name: String) {
    updateAdminSettingsChannel(input: { id: $id, name: $name }) {
      adminSettingsChannel { id _id name }
    }
  }
`;

