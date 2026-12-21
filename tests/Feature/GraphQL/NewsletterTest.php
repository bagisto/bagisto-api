<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Illuminate\Support\Facades\DB;
use Webkul\BagistoApi\Tests\GraphQLTestCase;

class NewsletterTest extends GraphQLTestCase
{
    /**
     * Bug 4 regression — `createNewsletterSubscription` mutation lost `customerEmail`
     * because the camelCase JSON key never landed on the snake-case DTO.
     */
    public function test_create_newsletter_hydrates_customer_email_via_graphql(): void
    {
        $this->seedRequiredData();

        $customer = $this->createCustomer([
            'token' => md5(uniqid((string) rand(), true)),
        ]);

        $email = 'nl-gql-'.uniqid().'@example.com';

        $mutation = <<<'GQL'
            mutation subscribe($input: createNewsletterSubscriptionInput!) {
              createNewsletterSubscription(input: $input) {
                newsletterSubscription { success message }
              }
            }
        GQL;

        $response = $this->authenticatedGraphQL($customer, $mutation, [
            'input' => ['customerEmail' => $email],
        ]);

        $response->assertOk();
        expect($response->json('data.createNewsletterSubscription.newsletterSubscription.success'))->toBeTrue();
        expect(DB::table('subscribers_list')->where('email', $email)->exists())->toBeTrue();
    }
}
