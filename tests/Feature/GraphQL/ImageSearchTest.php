<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Illuminate\Support\Facades\Storage;
use Webkul\BagistoApi\Tests\GraphQLTestCase;
use Webkul\MagicAI\Facades\MagicAI;
use Webkul\Product\Repositories\SearchRepository;

class ImageSearchTest extends GraphQLTestCase
{
    /**
     * Test image search over graphql stores the image and returns tensorflow keywords when ai is off.
     */
    public function test_image_search_over_graphql_stores_the_image_and_returns_tensorflow_keywords_when_ai_is_off(): void
    {
        $this->seedRequiredData();
        $this->setConfig([
            'magic_ai.general.settings.enabled' => '0',
            'magic_ai.storefront_features.image_search.enabled' => '0',
        ]);

        $response = $this->graphQL($this->mutation(), [
            'input' => [
                'image' => $this->base64Image(),
                'fileName' => 'product.png',
                'mimeType' => 'image/png',
            ],
        ]);

        $response->assertOk();
        expect($response->json('errors'))->toBeNull();

        $data = $response->json('data.createImageSearch.imageSearch');

        expect($data['keywords'])->toBe('')
            ->and($data['engine'])->toBe('tensorflow')
            ->and($data['imageUrl'])->toContain($this->searchImagesPath());

        Storage::disk('public')->assertExists(str_replace('/storage/', '', parse_url($data['imageUrl'], PHP_URL_PATH)));
    }

    /**
     * Test image search over graphql uses magic ai when both features are enabled.
     */
    public function test_image_search_over_graphql_uses_magic_ai_when_both_features_are_enabled(): void
    {
        $this->seedRequiredData();
        $this->setConfig([
            'magic_ai.general.settings.enabled' => '1',
            'magic_ai.storefront_features.image_search.enabled' => '1',
        ]);

        MagicAI::shouldReceive('analyzeImage')
            ->once()
            ->andReturn('blue cotton shirt');

        $response = $this->graphQL($this->mutation(), [
            'input' => [
                'image' => $this->base64Image(),
                'fileName' => 'shirt.png',
            ],
        ]);

        $response->assertOk();
        expect($response->json('errors'))->toBeNull();

        $data = $response->json('data.createImageSearch.imageSearch');

        expect($data['keywords'])->toBe('blue cotton shirt')
            ->and($data['engine'])->toBe('ai');
    }

    /**
     * Test image search over graphql rejects an invalid payload.
     */
    public function test_image_search_over_graphql_rejects_an_invalid_payload(): void
    {
        $this->seedRequiredData();

        $response = $this->graphQL($this->mutation(), [
            'input' => [
                'image' => 'not-a-real-base64!!',
            ],
        ]);

        $response->assertOk();
        expect($response->json('errors'))->not->toBeNull();
    }

    /**
     * Set up the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->app['url']->forceRootUrl('http://localhost');
        Storage::fake('public');
    }

    /**
     * Mutation.
     */
    private function mutation(): string
    {
        return <<<'GQL'
            mutation createImageSearch($input: createImageSearchInput!) {
                createImageSearch(input: $input) {
                    imageSearch {
                        imageUrl
                        keywords
                        engine
                    }
                }
            }
        GQL;
    }

    /**
     * Base64 image.
     */
    private function base64Image(): string
    {
        return 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
    }

    /**
     * The url path the running core's search images are stored under.
     */
    private function searchImagesPath(): string
    {
        return defined(SearchRepository::class.'::SEARCH_IMAGES_DIRECTORY')
            ? '/'.SearchRepository::SEARCH_IMAGES_DIRECTORY.'/'.now()->toDateString().'/'
            : '/product-search/';
    }
}
