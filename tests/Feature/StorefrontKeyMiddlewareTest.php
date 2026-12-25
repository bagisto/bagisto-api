<?php

namespace Webkul\BagistoApi\Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Mockery;
use Symfony\Component\HttpFoundation\Response;
use Webkul\BagistoApi\Http\Middleware\VerifyGraphQLStorefrontKey;
use Webkul\BagistoApi\Http\Middleware\VerifyStorefrontKey;
use Webkul\BagistoApi\Models\StorefrontKey;
use Webkul\BagistoApi\Services\ApiKeyService;
use Webkul\BagistoApi\Tests\BagistoApiTestCase;

class StorefrontKeyMiddlewareTest extends BagistoApiTestCase
{
    /**
     * The products query constant.
     */
    private const PRODUCTS_QUERY = '{ products { edges { node { id } } } }';

    // ========================================================================
    // Key Enforcement
    // ========================================================================

    /**
     * Test graphql query string on post requires a key.
     */
    public function test_graphql_query_string_on_post_requires_a_key(): void
    {
        $response = $this->runGraphQL($this->graphQLRequest('/api/graphql?query='.urlencode(self::PRODUCTS_QUERY)));

        expect($response->getStatusCode())->toBe(401);
    }

    /**
     * Test graphql get with query requires a key.
     */
    public function test_graphql_get_with_query_requires_a_key(): void
    {
        $request = Request::create('/api/graphql', 'GET', ['query' => self::PRODUCTS_QUERY]);

        expect($this->runGraphQL($request)->getStatusCode())->toBe(401);
    }

    /**
     * Test graphql query selecting typename requires a key.
     */
    public function test_graphql_query_selecting_typename_requires_a_key(): void
    {
        $body = json_encode(['query' => '{ products { edges { node { id __typename } } } }']);

        expect($this->runGraphQL($this->graphQLRequest('/api/graphql', $body))->getStatusCode())->toBe(401);
    }

    /**
     * Test graphql query mixing introspection and data requires a key.
     */
    public function test_graphql_query_mixing_introspection_and_data_requires_a_key(): void
    {
        $body = json_encode(['query' => '{ __schema { queryType { name } } products { edges { node { id } } } }']);

        expect($this->runGraphQL($this->graphQLRequest('/api/graphql', $body))->getStatusCode())->toBe(401);
    }

    /**
     * Test graphql operation named after a public operation requires a key.
     */
    public function test_graphql_operation_named_after_a_public_operation_requires_a_key(): void
    {
        $body = json_encode([
            'query' => 'query __schema { products { edges { node { id } } } }',
            'operationName' => '__schema',
        ]);

        expect($this->runGraphQL($this->graphQLRequest('/api/graphql', $body))->getStatusCode())->toBe(401);
    }

    /**
     * Test graphql raw graphql body requires a key.
     */
    public function test_graphql_raw_graphql_body_requires_a_key(): void
    {
        $request = $this->graphQLRequest('/api/graphql', self::PRODUCTS_QUERY, [], 'application/graphql');

        expect($this->runGraphQL($request)->getStatusCode())->toBe(401);
    }

    /**
     * Test graphql pure introspection is public.
     */
    public function test_graphql_pure_introspection_is_public(): void
    {
        $body = json_encode(['query' => '{ __schema { queryType { name } } __typename }']);

        expect($this->runGraphQL($this->graphQLRequest('/api/graphql', $body))->getStatusCode())->toBe(200);
    }

    /**
     * Test graphql valid key passes.
     */
    public function test_graphql_valid_key_passes(): void
    {
        $key = $this->createKey();
        $body = json_encode(['query' => self::PRODUCTS_QUERY]);

        $response = $this->runGraphQL($this->graphQLRequest('/api/graphql', $body, ['X-STOREFRONT-KEY' => $key]));

        expect($response->getStatusCode())->toBe(200);
    }

    /**
     * Test graphql rate limit is enforced.
     */
    public function test_graphql_rate_limit_is_enforced(): void
    {
        $key = $this->createKey(['rate_limit' => 2]);
        $body = json_encode(['query' => self::PRODUCTS_QUERY]);

        $statuses = [];

        foreach (range(1, 3) as $attempt) {
            $statuses[] = $this->runGraphQL($this->graphQLRequest('/api/graphql', $body, ['X-STOREFRONT-KEY' => $key]))->getStatusCode();
        }

        expect($statuses)->toBe([200, 200, 429]);
    }

    /**
     * Test rest rate limit is per client ip.
     */
    public function test_rest_rate_limit_is_per_client_ip(): void
    {
        $key = $this->createKey(['rate_limit' => 2]);

        expect($this->runRest($key)->getStatusCode())->toBe(200);
        expect($this->runRest($key)->getStatusCode())->toBe(200);
        expect($this->runRest($key)->getStatusCode())->toBe(429);
        expect($this->runRest($key, '198.51.100.20')->getStatusCode())->toBe(200);
    }

    /**
     * Test expired key is rejected.
     */
    public function test_expired_key_is_rejected(): void
    {
        $key = $this->createKey(['expires_at' => now()->subMinute()]);

        expect($this->runRest($key)->getStatusCode())->toBe(401);
    }

    /**
     * Test soft deleted key is rejected.
     */
    public function test_soft_deleted_key_is_rejected(): void
    {
        $key = $this->createKey(['deleted_at' => now()]);

        expect($this->runRest($key)->getStatusCode())->toBe(401);
    }

    /**
     * Test key deleted after validation stops working immediately.
     */
    public function test_key_deleted_after_validation_stops_working_immediately(): void
    {
        $key = $this->createKey();

        expect($this->runRest($key)->getStatusCode())->toBe(200);

        StorefrontKey::where('key', $key)->first()->delete();

        expect($this->runRest($key)->getStatusCode())->toBe(401);
    }

    /**
     * Test cached key is rejected once it expires.
     */
    public function test_cached_key_is_rejected_once_it_expires(): void
    {
        $key = $this->createKey(['expires_at' => now()->addMinutes(10)]);

        expect($this->runRest($key)->getStatusCode())->toBe(200);

        $this->travel(11)->minutes();

        expect(app(ApiKeyService::class)->validate($key, ApiKeyService::KEY_TYPE_SHOP, '203.0.113.10')['valid'])->toBeFalse();
    }

    // ========================================================================
    // Refusal Messages
    // ========================================================================

    /**
     * Test a missing rest key answers the problem fields, the code and the camelCase extras.
     */
    public function test_rest_missing_key_answers_the_translated_message(): void
    {
        $response = app(VerifyStorefrontKey::class)->handle(Request::create('/api/shop/products', 'GET'), fn () => response()->json([]));

        expect($response->getStatusCode())->toBe(401);

        expect(json_decode($response->getContent(), true))->toBe([
            'type' => '/errors/401',
            'title' => 'Unauthorized',
            'status' => 401,
            'detail' => 'X-STOREFRONT-KEY header is required',
            'message' => 'X-STOREFRONT-KEY header is required',
            'error' => 'missing_key',
            'headerName' => 'X-STOREFRONT-KEY',
            'keyType' => 'shop',
        ]);
    }

    /**
     * Test an unknown rest key answers the problem fields and the code.
     */
    public function test_rest_unknown_key_answers_the_translated_message(): void
    {
        $response = $this->runRest('pk_storefront_'.Str::random(32));

        expect($response->getStatusCode())->toBe(401);

        expect(json_decode($response->getContent(), true))->toBe([
            'type' => '/errors/401',
            'title' => 'Unauthorized',
            'status' => 401,
            'detail' => 'Invalid or inactive shop API key',
            'message' => 'Invalid or inactive shop API key',
            'error' => 'invalid_key',
        ]);
    }

    /**
     * Test a key used from an address outside its list names the address rule.
     */
    public function test_rest_key_from_a_disallowed_ip_answers_the_translated_message(): void
    {
        $key = $this->createKey(['allowed_ips' => json_encode(['198.51.100.1'])]);

        $response = $this->runRest($key);

        expect($response->getStatusCode())->toBe(403);

        expect(json_decode($response->getContent(), true))->toBe([
            'type' => '/errors/403',
            'title' => 'Forbidden',
            'status' => 403,
            'detail' => 'IP address not allowed for this key',
            'message' => 'IP address not allowed for this key',
            'error' => 'invalid_key',
        ]);
    }

    /**
     * Test the rest refusals follow the application locale.
     */
    public function test_rest_refusals_follow_the_locale(): void
    {
        app()->setLocale('fr');

        $missing = app(VerifyStorefrontKey::class)->handle(Request::create('/api/shop/products', 'GET'), fn () => response()->json([]));

        $unknown = $this->runRest('pk_storefront_'.Str::random(32));

        expect(json_decode($missing->getContent(), true)['message'])
            ->toBe(trans('bagistoapi::app.graphql.headers.api-key-header-required', ['header' => 'X-STOREFRONT-KEY'], 'fr'))
            ->not->toBe('X-STOREFRONT-KEY header is required');

        expect(json_decode($unknown->getContent(), true)['message'])
            ->toBe(trans('bagistoapi::app.graphql.headers.api-key-invalid-or-inactive', ['type' => 'shop'], 'fr'));
    }

    /**
     * Test the rest rate limit refusal carries the problem fields and retryAfter.
     */
    public function test_rest_rate_limit_refusal_carries_the_problem_fields(): void
    {
        $key = $this->createKey(['rate_limit' => 1]);

        $this->runRest($key);

        $response = $this->runRest($key);

        $refused = json_decode($response->getContent(), true);

        expect($response->getStatusCode())->toBe(429);
        expect($response->headers->get('Retry-After'))->toBe((string) $refused['retryAfter']);

        expect($refused)->toMatchArray([
            'type' => '/errors/429',
            'title' => 'Too Many Requests',
            'status' => 429,
            'detail' => 'Rate limit exceeded',
            'message' => 'Rate limit exceeded',
            'error' => 'rate_limit_exceeded',
        ]);

        expect($refused)->not->toHaveKey('retry_after');
    }

    /**
     * Test a failed key lookup answers 503 with Retry-After and does not send the exception message.
     */
    public function test_rest_failed_lookup_answers_503_without_the_exception(): void
    {
        $service = Mockery::mock(ApiKeyService::class);

        $service->shouldReceive('validate')->andReturn([
            'valid' => false,
            'client' => null,
            'message' => 'Validation error: SQLSTATE[HY000] [2002] Connection refused',
            'reason' => ApiKeyService::REASON_UNVERIFIABLE,
        ]);

        $request = Request::create('/api/shop/products', 'GET');
        $request->headers->set('X-STOREFRONT-KEY', 'pk_storefront_'.Str::random(32));

        $response = (new VerifyStorefrontKey($service))->handle($request, fn () => response()->json([]));

        expect($response->getStatusCode())->toBe(503);
        expect($response->headers->get('Retry-After'))->toBe((string) ApiKeyService::UNVERIFIABLE_RETRY_AFTER);

        expect(json_decode($response->getContent(), true))->toBe([
            'type' => '/errors/503',
            'title' => 'Service Unavailable',
            'status' => 503,
            'detail' => 'The API key could not be verified. Please try again.',
            'message' => 'The API key could not be verified. Please try again.',
            'error' => 'key_unverifiable',
            'retryAfter' => ApiKeyService::UNVERIFIABLE_RETRY_AFTER,
        ]);
    }

    /**
     * Test a failed key lookup answers 503 over graphql as it does over rest.
     */
    public function test_graphql_failed_lookup_answers_503(): void
    {
        $service = Mockery::mock(ApiKeyService::class);

        $service->shouldReceive('validate')->andReturn([
            'valid' => false,
            'client' => null,
            'message' => 'Validation error: SQLSTATE[HY000] [2002] Connection refused',
            'reason' => ApiKeyService::REASON_UNVERIFIABLE,
        ]);

        $request = $this->graphQLRequest('/api/graphql', json_encode(['query' => self::PRODUCTS_QUERY]), ['X-STOREFRONT-KEY' => 'pk_storefront_'.Str::random(32)]);

        $response = (new VerifyGraphQLStorefrontKey($service))->handle($request, fn () => response()->json(['data' => []]));

        $body = json_decode($response->getContent(), true);

        expect($response->getStatusCode())->toBe(503);
        expect($response->headers->get('Retry-After'))->toBe((string) ApiKeyService::UNVERIFIABLE_RETRY_AFTER);
        expect($body['error'])->toBe('key_unverifiable');
        expect($body['status'])->toBe(503);
        expect($body['message'])->toBe('The API key could not be verified. Please try again.');
        expect($body['errors'][0]['extensions']['code'])->toBe('key_unverifiable');
    }

    /**
     * Test an unknown key answers 401 over rest and over graphql alike.
     */
    public function test_an_unknown_key_answers_401_on_both_transports(): void
    {
        $key = 'pk_storefront_'.Str::random(32);

        $graphQL = $this->runGraphQL($this->graphQLRequest('/api/graphql', json_encode(['query' => self::PRODUCTS_QUERY]), ['X-STOREFRONT-KEY' => $key]));

        expect($this->runRest($key)->getStatusCode())->toBe(401);
        expect($graphQL->getStatusCode())->toBe(401);
    }

    /**
     * Test the graphql refusals carry the lowercase code of the top-level error in extensions.
     */
    public function test_graphql_refusals_keep_their_body(): void
    {
        $body = json_encode(['query' => self::PRODUCTS_QUERY]);

        $missing = json_decode($this->runGraphQL($this->graphQLRequest('/api/graphql', $body))->getContent(), true);

        $unknown = json_decode($this->runGraphQL($this->graphQLRequest('/api/graphql', $body, ['X-STOREFRONT-KEY' => 'pk_storefront_'.Str::random(32)]))->getContent(), true);

        expect($missing['message'])->toBe('X-STOREFRONT-KEY header is required for this operation');
        expect($missing['error'])->toBe('missing_key');
        expect($missing['type'])->toBe('/errors/401');
        expect($missing['title'])->toBe('Unauthorized');
        expect($missing['status'])->toBe(401);
        expect($missing['detail'])->toBe($missing['message']);
        expect($missing['headerName'])->toBe('X-STOREFRONT-KEY');
        expect($missing['keyType'])->toBe('shop');
        expect($missing)->not->toHaveKeys(['header_name', 'key_type']);
        expect($missing['errors'][0]['message'])->toBe($missing['message']);
        expect($missing['errors'][0]['extensions']['code'])->toBe('missing_key');

        expect($unknown['message'])->toBe('Invalid API key');
        expect($unknown['error'])->toBe('invalid_key');
        expect($unknown['errors'][0]['extensions']['code'])->toBe('invalid_key');
    }

    /**
     * Test the graphql rate limit refusal keeps its body and its English message.
     */
    public function test_graphql_rate_limit_refusal_keeps_its_body(): void
    {
        $key = $this->createKey(['rate_limit' => 1]);
        $body = json_encode(['query' => self::PRODUCTS_QUERY]);

        $this->runGraphQL($this->graphQLRequest('/api/graphql', $body, ['X-STOREFRONT-KEY' => $key]));

        $refused = json_decode($this->runGraphQL($this->graphQLRequest('/api/graphql', $body, ['X-STOREFRONT-KEY' => $key]))->getContent(), true);

        expect($refused['message'])->toBe('Rate limit exceeded');
        expect($refused['error'])->toBe('rate_limit_exceeded');
        expect($refused['type'])->toBe('/errors/429');
        expect($refused['title'])->toBe('Too Many Requests');
        expect($refused['status'])->toBe(429);
        expect($refused['detail'])->toBe($refused['message']);
        expect($refused['retryAfter'])->toBeInt();
        expect($refused)->not->toHaveKey('retry_after');
        expect($refused['errors'][0]['extensions']['code'])->toBe('rate_limit_exceeded');
    }

    /**
     * The base case swaps both middlewares for pass-through stubs; these tests need the real ones.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withMiddleware([
            VerifyGraphQLStorefrontKey::class,
            VerifyStorefrontKey::class,
        ]);
    }

    /**
     * Create key.
     */
    private function createKey(array $attributes = []): string
    {
        $key = 'pk_storefront_'.Str::random(32);

        DB::table('storefront_keys')->insert(array_merge([
            'name' => 'Middleware test '.Str::random(12),
            'key' => $key,
            'key_type' => 'shop',
            'is_active' => true,
            'rate_limit' => 100,
            'created_at' => now(),
            'updated_at' => now(),
        ], $attributes));

        return $key;
    }

    /**
     * Graph qlrequest.
     */
    private function graphQLRequest(string $uri, string $body = '', array $headers = [], string $contentType = 'application/json'): Request
    {
        $request = Request::create($uri, 'POST', [], [], [], [
            'CONTENT_TYPE' => $contentType,
            'REMOTE_ADDR' => '203.0.113.10',
        ], $body);

        foreach ($headers as $name => $value) {
            $request->headers->set($name, $value);
        }

        return $request;
    }

    /**
     * Run graph ql.
     */
    private function runGraphQL(Request $request): Response
    {
        return app(VerifyGraphQLStorefrontKey::class)->handle($request, fn () => response()->json(['data' => []]));
    }

    /**
     * Run rest.
     */
    private function runRest(string $key, string $ip = '203.0.113.10'): Response
    {
        $request = Request::create('/api/shop/products', 'GET', [], [], [], ['REMOTE_ADDR' => $ip]);
        $request->headers->set('X-STOREFRONT-KEY', $key);

        return app(VerifyStorefrontKey::class)->handle($request, fn () => response()->json([]));
    }
}
