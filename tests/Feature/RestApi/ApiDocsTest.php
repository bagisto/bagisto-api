<?php

namespace Webkul\BagistoApi\Tests\Feature\RestApi;

use Webkul\BagistoApi\Tests\RestApiTestCase;

class ApiDocsTest extends RestApiTestCase
{
    /**
     * The API Platform documentation page requested by a browser is served as HTML.
     */
    public function test_api_docs_page_renders_as_html(): void
    {
        $response = $this->get('/api/docs', ['Accept' => 'text/html']);

        $response->assertOk();
        expect($response->getContent())->toContain('<!DOCTYPE html>');
        expect($response->headers->get('Content-Type'))->toContain('text/html');
    }

    /**
     * The shop OpenAPI document is served as JSON.
     */
    public function test_shop_docs_spec_is_json(): void
    {
        $response = $this->get('/api/shop/docs');

        $response->assertOk();
        expect($response->headers->get('Content-Type'))->toContain('application/json');
        expect($response->json())->toHaveKey('paths');
    }

    /**
     * The admin OpenAPI document is served as JSON.
     */
    public function test_admin_docs_spec_is_json(): void
    {
        $response = $this->get('/api/admin/docs');

        $response->assertOk();
        expect($response->headers->get('Content-Type'))->toContain('application/json');
        expect($response->json())->toHaveKey('paths');
    }

    /**
     * A browser opening the storefront GraphQL endpoint gets the playground with the package's own assets.
     */
    public function test_storefront_graphql_endpoint_serves_the_packaged_playground_to_a_browser(): void
    {
        $response = $this->get('/api/graphql', ['Accept' => 'text/html']);

        $response->assertOk();
        expect($response->headers->get('Content-Type'))->toContain('text/html');
        expect($response->getContent())
            ->toContain('/vendor/bagisto-api/js/graphiql.min.js')
            ->not->toContain('esm.sh');
    }

    /**
     * The admin GraphQL playground renders as HTML.
     */
    public function test_admin_graphiql_page_renders(): void
    {
        $response = $this->get('/api/admin/graphiql', ['Accept' => 'text/html']);

        $response->assertOk();
        expect($response->headers->get('Content-Type'))->toContain('text/html');
    }
}
