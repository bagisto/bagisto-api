// Admin Marketing — Newsletter Subscribers GraphQL operations.
// No create — subscriptions originate from the storefront.

export const ADMIN_SUBSCRIBER_QUERY = `
  query adminMarketingSubscriber($id: ID!) {
    adminMarketingSubscriber(id: $id) {
      id _id email isSubscribed
    }
  }
`;

export const ADMIN_SUBSCRIBER_UPDATE_MUTATION = `
  mutation updateAdminMarketingSubscriber($input: updateAdminMarketingSubscriberInput!) {
    updateAdminMarketingSubscriber(input: $input) {
      adminMarketingSubscriber { id _id isSubscribed }
    }
  }
`;

