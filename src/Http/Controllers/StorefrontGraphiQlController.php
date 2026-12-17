<?php

namespace Webkul\BagistoApi\Http\Controllers;

use ApiPlatform\Laravel\GraphQl\Controller\GraphiQlController;
use Illuminate\Http\Response;

readonly class StorefrontGraphiQlController extends GraphiQlController
{
    /**
     * Serve the storefront playground, whose assets ship with the package, where API Platform
     * would load GraphiQL from a CDN that the Content-Security-Policy blocks.
     */
    public function __invoke(): Response
    {
        return app(GraphQLPlaygroundController::class)();
    }
}
