<?php

namespace Webkul\BagistoApi\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Webkul\BagistoApi\Services\ApiKeyService;
use Webkul\BagistoApi\Support\ProblemBody;

class VerifyStorefrontKey
{
    /**
     * Create a new instance.
     */
    public function __construct(
        protected ApiKeyService $apiKeyService
    ) {}

    /**
     * Handle the request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();

        $keyType = $this->getRequiredKeyType($path);

        if ($keyType === null) {
            return $next($request);
        }

        if ($this->isDocumentationEndpoint($request)) {
            return $next($request);
        }

        $key = ApiKeyService::getKeyFromRequest($request, $keyType);

        if (! $key) {
            return $this->missingKeyResponse($keyType);
        }

        if (
            app()->environment('testing')
            && $this->isTestKey($key)
        ) {
            $request->attributes->set('api_key', [
                'id' => 'test-key',
                'name' => 'Test Key',
                'rate_limit' => 10000,
            ]);
            $request->attributes->set('key_type', $keyType);
            $request->attributes->set('rate_limit', [
                'allowed' => true,
                'remaining' => 10000,
                'reset_at' => 0,
            ]);

            return $next($request);
        }

        $ipAddress = $request->ip();

        $validation = $this->apiKeyService->validate($key, $keyType, $ipAddress);

        if (! $validation['valid']) {
            return $this->refusedKeyResponse($validation, $keyType);
        }

        $client = $validation['client'];
        $rateLimit = $this->apiKeyService->checkRateLimit($client, $ipAddress);

        $request->attributes->set('api_key', $client);
        $request->attributes->set('key_type', $keyType);
        $request->attributes->set('rate_limit', $rateLimit);

        if (! $rateLimit['allowed']) {
            return $this->rateLimitExceededResponse($rateLimit);
        }

        $response = $next($request);

        return $this->addRateLimitHeaders($response, $rateLimit);
    }

    /**
     * Determine which API key type a route requires, or null for admin routes,
     * which authenticate with the `admin-api` Bearer token instead.
     */
    protected function getRequiredKeyType(string $path): ?string
    {
        if (str_starts_with($path, '/api/admin')) {
            return null;
        }

        if (str_starts_with($path, '/api/shop')) {
            return ApiKeyService::KEY_TYPE_SHOP;
        }

        return null;
    }

    /**
     * Check if the request is to a documentation endpoint.
     * GET requests to API documentation and playgrounds bypass authentication.
     */
    protected function isDocumentationEndpoint(Request $request): bool
    {
        $path = $request->getPathInfo();
        $method = $request->method();

        if ($method !== 'GET') {
            return false;
        }

        $documentationPaths = [
            '/api',
            '/api/docs',
            '/api/shop',
            '/api/shop/docs',
            '/api/admin',
            '/api/admin/docs',
            '/api/graphql',
            '/graphql',
            '/graphiql',
            '/admin/graphiql',
            '/api/admin/graphiql',
        ];

        foreach ($documentationPaths as $docPath) {
            if (
                $path === $docPath
                || strpos($path, $docPath.'?') === 0
            ) {
                return true;
            }
        }

        if (
            strpos($path, '/api/graphiql') === 0
            || strpos($path, '/api/graphql') === 0
            || strpos($path, '/api/graphql/playground') === 0
        ) {
            return true;
        }

        return false;
    }

    /**
     * Return missing API key response.
     */
    protected function missingKeyResponse(string $keyType = 'shop'): JsonResponse
    {
        $headerName = $keyType === 'admin' ? 'X-Admin-Key' : 'X-STOREFRONT-KEY';

        $message = trans('bagistoapi::app.graphql.headers.api-key-header-required', ['header' => $headerName]);

        return response()->json(ProblemBody::make(401, $message, 'missing_key', [
            'headerName' => $headerName,
            'keyType' => $keyType,
        ]), 401);
    }

    /**
     * The translated message for a key the service refused, by the reason it gave.
     */
    protected function apiKeyRefusalMessage(array $validation, string $keyType): string
    {
        return match ($validation['reason'] ?? null) {
            ApiKeyService::REASON_INVALID_KEY => trans('bagistoapi::app.graphql.headers.api-key-invalid-or-inactive', ['type' => $keyType]),
            ApiKeyService::REASON_IP_NOT_ALLOWED => trans('bagistoapi::app.graphql.headers.api-key-ip-not-allowed'),
            ApiKeyService::REASON_UNVERIFIABLE => trans('bagistoapi::app.graphql.headers.api-key-unverifiable'),
            default => (string) ($validation['message'] ?? trans('bagistoapi::app.graphql.headers.api-key-invalid')),
        };
    }

    /**
     * Answer a refused key: 503 when it could not be checked, 403 from an address it does not allow, 401 otherwise.
     */
    protected function refusedKeyResponse(array $validation, string $keyType): Response
    {
        $message = $this->apiKeyRefusalMessage($validation, $keyType);

        $reason = $validation['reason'] ?? null;

        if ($reason === ApiKeyService::REASON_UNVERIFIABLE) {
            $retryAfter = ApiKeyService::UNVERIFIABLE_RETRY_AFTER;

            return response()->json(ProblemBody::make(503, $message, 'key_unverifiable', [
                'retryAfter' => $retryAfter,
            ]), 503, ['Retry-After' => (string) $retryAfter]);
        }

        $status = $reason === ApiKeyService::REASON_IP_NOT_ALLOWED ? 403 : 401;

        return response()->json(ProblemBody::make($status, $message, 'invalid_key'), $status);
    }

    /**
     * Return rate limit exceeded response.
     */
    protected function rateLimitExceededResponse(array $rateLimit): Response
    {
        $retryAfter = $rateLimit['reset_at'] ?? 60;

        $message = trans('bagistoapi::app.graphql.headers.api-key-rate-limit-exceeded');

        return response()->json(ProblemBody::make(429, $message, 'rate_limit_exceeded', [
            'retryAfter' => $retryAfter,
        ]), 429, ['Retry-After' => (string) $retryAfter]);
    }

    /**
     * Add rate limit headers to response.
     */
    protected function addRateLimitHeaders(Response $response, array $rateLimit): Response
    {
        $response->headers->set('X-RateLimit-Limit', (string) ($rateLimit['limit'] ?? config('storefront.default_rate_limit', 100)));
        $response->headers->set('X-RateLimit-Remaining', (string) $rateLimit['remaining']);
        $response->headers->set('X-RateLimit-Reset', (string) ($rateLimit['reset_at'] ?? time() + 60));

        return $response;
    }

    /**
     * Check if the key is a test key (for testing environment).
     */
    protected function isTestKey(string $key): bool
    {
        return str_starts_with($key, 'pk_test_')
            || $key === 'test-key';
    }
}
