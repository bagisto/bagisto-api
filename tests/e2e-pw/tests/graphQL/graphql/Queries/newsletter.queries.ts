// graphql/Queries/newsletter.queries.ts

export const CREATE_NEWSLETTER = `
  mutation createNewsletterSubscription($input: createNewsletterSubscriptionInput!) {
    createNewsletterSubscription(input: $input) {
      newsletterSubscription {
        success
        message
      }
    }
  }
`;
