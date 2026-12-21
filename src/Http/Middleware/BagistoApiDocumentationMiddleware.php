<?php

namespace Webkul\BagistoApi\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BagistoApiDocumentationMiddleware
{
    /**
     * Handle the request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();

        if ($path === '/api') {
            return response()->view('webkul::api-platform.docs-index', [
                'documentation_url' => 'https://api-docs.bagisto.com',
                'graphql_playground_url' => config('app.url').'/api/graphql',

                'rest_apis' => [
                    [
                        'name' => 'Shop API',
                        'description' => 'The storefront API: catalog, cart, checkout and the customer account.',
                        'url' => '/api/shop',
                        'icon' => 'shop-api.svg',
                    ], [
                        'name' => 'Admin API',
                        'description' => 'The admin API: every menu of the admin panel.',
                        'url' => '/api/admin',
                        'icon' => 'admin-api.svg',
                    ],
                ],
            ])->header('Content-Type', 'text/html; charset=UTF-8');
        }

        return $next($request);
    }
}
