<?php

namespace Webkul\BagistoApi\Http\Controllers;

use Illuminate\Http\Request;

class ApiEntrypointController
{
    /**
     * Handle the invoke magic method.
     */
    public function __invoke(Request $request, ?string $index = null, ?string $_format = null)
    {
        if (
            $_format
            && $_format !== ''
        ) {
            app()->make('api_platform.openapi.factory')->__invoke();
        }

        return view('webkul::api-platform.docs-index', [
            'documentation_url' => 'https://api-docs.bagisto.com',

            'rest_apis' => [
                [
                    'name' => 'Shop API',
                    'description' => 'The storefront API: catalog, cart, checkout and the customer account.',
                    'url' => '/api/shop',
                    'icon' => 'shop-api.svg',
                    'type' => 'shop',
                ], [
                    'name' => 'Admin API',
                    'description' => 'The admin API: every menu of the admin panel.',
                    'url' => '/api/admin',
                    'icon' => 'admin-api.svg',
                    'type' => 'admin',
                ],
            ],

            'graphql_url' => '/graphql',
            'graphql_playground_url' => '/graphiql',
        ]);
    }
}
