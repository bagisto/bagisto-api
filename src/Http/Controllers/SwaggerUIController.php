<?php

namespace Webkul\BagistoApi\Http\Controllers;

use ApiPlatform\OpenApi\Factory\OpenApiFactoryInterface;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use Webkul\BagistoApi\Providers\BagistoApiServiceProvider;
use Webkul\BagistoApi\Services\OpenApiSerializer;

class SwaggerUIController extends Controller
{
    /**
     * Display Swagger UI for the shop API.
     */
    public function shopApi(): View
    {
        $specData = $this->getOpenApiSpec('shop');

        return view('webkul::api-platform.swagger-ui-embedded', [
            'title' => 'Bagisto Shop API',
            'description' => 'The storefront API: catalog, cart, checkout and the customer account.',
            'specData' => $specData,
            'endpoint' => 'shop',
            'defaultServer' => '/api/shop',
        ]);
    }

    /**
     * Display Swagger UI for the admin API.
     */
    public function adminApi(): View
    {
        $specData = $this->getOpenApiSpec('admin');

        return view('webkul::api-platform.swagger-ui-embedded', [
            'title' => 'Bagisto Admin API',
            'description' => 'The admin API: every menu of the admin panel.',
            'specData' => $specData,
            'endpoint' => 'admin',
            'defaultServer' => '/api/admin',
        ]);
    }

    /**
     * Return the shop OpenAPI document as JSON.
     */
    public function shopApiDocs()
    {
        $specData = $this->getOpenApiSpec('shop');

        return response()->json($specData, 200, [], JSON_UNESCAPED_SLASHES);
    }

    /**
     * Return the admin OpenAPI document as JSON.
     */
    public function adminApiDocs()
    {
        $specData = $this->getOpenApiSpec('admin');

        return response()->json($specData, 200, [], JSON_UNESCAPED_SLASHES);
    }

    /**
     * Display links to the shop and admin API documentation.
     */
    public function index(): View
    {
        return view('webkul::api-platform.docs-index', [
            'apis' => [
                [
                    'name' => 'Shop API',
                    'description' => 'The storefront API: catalog, cart, checkout and the customer account.',
                    'url' => url('/api/shop'),
                    'icon' => '🛍️',
                ], [
                    'name' => 'Admin API',
                    'description' => 'The admin API: every menu of the admin panel.',
                    'url' => url('/api/admin'),
                    'icon' => '⚙️',
                ],
            ],
        ]);
    }

    /**
     * Build the OpenAPI document for Swagger UI and the JSON endpoints.
     */
    private function getOpenApiSpec(string $endpoint): array
    {
        try {
            $factory = app(OpenApiFactoryInterface::class);

            if (! $factory) {
                throw new \Exception(__('bagistoapi::app.graphql.docs.openapi-unavailable'));
            }

            $context = [
                'endpoint' => $endpoint,
                'base_url' => request()->getBaseUrl(),
                'request' => request(),
            ];

            $openApi = $factory($context);

            $array = OpenApiSerializer::toArray($openApi);

            return $array ?: [];

        } catch (\Exception $exception) {
            \Log::error('OpenAPI Spec Generation Error: '.$exception->getMessage(), [
                'exception' => $exception,
                'endpoint' => $endpoint,
                'trace' => $exception->getTraceAsString(),
            ]);

            return [
                'openapi' => '3.0.0',

                'info' => [
                    'title' => 'Error',
                    'version' => BagistoApiServiceProvider::BAGISTO_API_VERSION,
                    'description' => 'Failed to generate OpenAPI specification: '.$exception->getMessage(),
                ],

                'paths' => [],

                'components' => [
                    'schemas' => [],
                ],
            ];
        }
    }
}
