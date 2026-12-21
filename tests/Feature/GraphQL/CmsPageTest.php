<?php

namespace Webkul\BagistoApi\Tests\Feature\GraphQL;

use Webkul\BagistoApi\Tests\GraphQLTestCase;
use Webkul\CMS\Models\Page;
use Webkul\CMS\Models\PageTranslation;
use Webkul\Core\Models\Channel;

class CmsPageTest extends GraphQLTestCase
{
    /**
     * Test: Query all CMS pages collection.
     */
    public function test_get_cms_pages_collection(): void
    {
        $this->createTestCmsPage();

        $query = <<<'GQL'
            query getCmsPages {
              pages(first: 30) {
                edges {
                  node {
                    id
                    _id
                    layout
                    createdAt
                    updatedAt
                  }
                }
              }
            }
        GQL;

        $response = $this->graphQL($query);

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'pages' => [
                    'edges' => [
                        '*' => [
                            'node' => [
                                'id',
                                '_id',
                                'layout',
                                'createdAt',
                                'updatedAt',
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $edges = $response->json('data.pages.edges');
        expect($edges)->not()->toBeEmpty();
    }

    /**
     * Test: Query single CMS page by ID.
     */
    public function test_get_cms_page_by_id(): void
    {
        $testData = $this->createTestCmsPage();
        $pageId = '/api/shop/pages/'.$testData['page']->id;

        $query = <<<GQL
            query getCmsPage {
              page(id: "{$pageId}") {
                id
                _id
                layout
                createdAt
                updatedAt
                translation {
                  id
                  _id
                  pageTitle
                  urlKey
                  htmlContent
                  metaTitle
                  metaDescription
                  metaKeywords
                  locale
                  cmsPageId
                }
              }
            }
        GQL;

        $response = $this->graphQL($query);

        $response->assertOk();
        $data = $response->json('data.page');

        expect($data['_id'])->toBe($testData['page']->id);
        expect($data['layout'])->toBe('default');
        expect($data['translation']['pageTitle'])->toBe('Test About Us Page');
        expect($data['translation']['urlKey'])->toBe('test-about-us');
        expect($data['translation']['locale'])->toBe('en');
    }

    /**
     * Test: Query CMS page by URL key.
     */
    public function test_get_cms_page_by_url_key(): void
    {
        $this->createTestCmsPage();

        $query = <<<'GQL'
            query getCmsPageByUrlKey {
              page(urlKey: "test-about-us") {
                id
                _id
                translation {
                  pageTitle
                  urlKey
                }
              }
            }
        GQL;

        $response = $this->graphQL($query);

        $response->assertOk();
        $data = $response->json('data.page');

        expect($response->json('errors'))->toBeNull();
        expect($data)->not()->toBeEmpty();
        expect($data['translation']['urlKey'])->toBe('test-about-us');
    }

    /**
     * Test: Timestamps are returned in ISO8601 format.
     */
    public function test_cms_page_timestamps_are_iso8601_format(): void
    {
        $this->createTestCmsPage();

        $query = <<<'GQL'
            query getCmsPages {
              pages(first: 1) {
                edges {
                  node {
                    createdAt
                    updatedAt
                  }
                }
              }
            }
        GQL;

        $response = $this->graphQL($query);

        $response->assertOk();
        $page = $response->json('data.pages.edges.0.node');

        expect($page['createdAt'])->toMatch('/\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/');
        expect($page['updatedAt'])->toMatch('/\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/');
    }

    /**
     * Test: Query returns appropriate error for invalid ID.
     */
    public function test_invalid_cms_page_id_returns_error(): void
    {
        $query = <<<'GQL'
            query getCmsPage {
              page(id: "/api/shop/pages/99999") {
                id
                _id
              }
            }
        GQL;

        $response = $this->graphQL($query);

        $response->assertOk();
        expect($response->json('data.page'))->toBeNull();
    }

    /**
     * Test: Translation contains all expected fields.
     */
    public function test_cms_page_translation_contains_all_fields(): void
    {
        $testData = $this->createTestCmsPage();
        $pageId = '/api/shop/pages/'.$testData['page']->id;

        $query = <<<GQL
            query getCmsPage {
              page(id: "{$pageId}") {
                translation {
                  id
                  _id
                  pageTitle
                  urlKey
                  htmlContent
                  metaTitle
                  metaDescription
                  metaKeywords
                  locale
                  cmsPageId
                }
              }
            }
        GQL;

        $response = $this->graphQL($query);

        $response->assertOk();
        $translation = $response->json('data.page.translation');

        expect($translation)->toHaveKeys([
            'id',
            '_id',
            'pageTitle',
            'urlKey',
            'htmlContent',
            'metaTitle',
            'metaDescription',
            'metaKeywords',
            'locale',
            'cmsPageId',
        ]);

        expect($translation['pageTitle'])->toBe('Test About Us Page');
        expect($translation['htmlContent'])->toContain('test about us page content');
    }

    /**
     * Test: Query all CMS pages with edges/node pattern including translation.
     */
    public function test_get_cms_pages_with_edges_and_translation(): void
    {
        $testData = $this->createTestCmsPage();

        $query = <<<'GQL'
            query getCmsPagesDetails {
              pages(first: 30) {
                edges {
                  node {
                    id
                    _id
                    layout
                    createdAt
                    updatedAt
                    translation {
                      id
                      _id
                      pageTitle
                      urlKey
                      htmlContent
                      metaTitle
                      metaDescription
                      metaKeywords
                      locale
                    }
                  }
                }
              }
            }
        GQL;

        $response = $this->graphQL($query);

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'pages' => [
                    'edges' => [
                        '*' => [
                            'node' => [
                                'id',
                                '_id',
                                'layout',
                                'createdAt',
                                'updatedAt',

                                'translation' => [
                                    'id',
                                    '_id',
                                    'pageTitle',
                                    'urlKey',
                                    'htmlContent',
                                    'metaTitle',
                                    'metaDescription',
                                    'metaKeywords',
                                    'locale',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $edges = $response->json('data.pages.edges');
        expect($edges)->not()->toBeEmpty();

        $found = collect($edges)->first(fn ($edge) => $edge['node']['_id'] == $testData['page']->id);
        expect($found)->not()->toBeNull();
        expect($found['node']['translation']['pageTitle'])->toBe('Test About Us Page');
        expect($found['node']['translation']['urlKey'])->toBe('test-about-us');
        expect($found['node']['translation']['htmlContent'])->toContain('test about us page content');
        expect($found['node']['translation']['metaTitle'])->toBe('Test About Us');
        expect($found['node']['translation']['metaKeywords'])->toBe('test, about, us');
        expect($found['node']['translation']['locale'])->toBe('en');
    }

    /**
     * Test: Multiple CMS pages can be queried.
     */
    public function test_query_multiple_cms_pages(): void
    {
        $this->createTestCmsPage();
        $this->createTestCmsPage();

        $query = <<<'GQL'
            query getCmsPages {
              pages(first: 30) {
                edges {
                  node {
                    id
                    _id
                    translation {
                      pageTitle
                    }
                  }
                }
              }
            }
        GQL;

        $response = $this->graphQL($query);

        $response->assertOk();
        $edges = $response->json('data.pages.edges');

        expect(count($edges))->toBeGreaterThanOrEqual(2);
    }

    /**
     * Test: a page not assigned to the current channel is not returned.
     */
    public function test_page_of_another_channel_is_not_returned(): void
    {
        $this->seedRequiredData();

        $otherChannel = Channel::factory()->create();

        $page = Page::factory()->create(['layout' => 'default']);
        $page->channels()->attach($otherChannel->id);

        PageTranslation::factory()->create([
            'cms_page_id' => $page->id,
            'locale' => 'en',
            'page_title' => 'Other Channel Page',
            'url_key' => 'other-channel-page',
            'html_content' => '<p>Hidden</p>',
        ]);

        $response = $this->graphQL('query { page(urlKey: "other-channel-page") { _id } }');

        $response->assertOk();

        expect($response->json('errors'))->not->toBeEmpty()
            ->and($response->json('data.page'))->toBeNull();
    }

    /**
     * The pages list and a page by id leave out pages of other channels, as the storefront does.
     */
    public function test_pages_list_and_item_leave_out_other_channels(): void
    {
        $this->seedRequiredData();

        $otherChannel = Channel::factory()->create();

        $page = Page::factory()->create(['layout' => 'default']);
        $page->channels()->attach($otherChannel->id);

        PageTranslation::factory()->create([
            'cms_page_id' => $page->id,
            'locale' => 'en',
            'page_title' => 'Other Channel Page',
            'url_key' => 'other-channel-list-page',
            'html_content' => '<p>Hidden</p>',
        ]);

        $list = $this->graphQL('query { pages(first: 50) { edges { node { _id } } } }');

        $list->assertOk();
        expect($list->json('errors'))->toBeNull()
            ->and(collect($list->json('data.pages.edges'))->pluck('node._id')->all())->not->toContain($page->id);

        $item = $this->graphQL('query($id: ID!) { page(id: $id) { _id } }', ['id' => '/api/shop/pages/'.$page->id]);

        $item->assertOk();
        expect($item->json('data.page'))->toBeNull()
            ->and($item->json('errors'))->not->toBeEmpty();
    }

    /**
     * Create test CMS page with translation.
     */
    private function createTestCmsPage(): array
    {
        $this->seedRequiredData();

        $channel = Channel::first();
        if (! $channel) {
            $channel = Channel::factory()->create();
        }

        $page = Page::factory()->create([
            'layout' => 'default',
        ]);

        $page->channels()->attach($channel->id);

        $translation = PageTranslation::factory()->create([
            'cms_page_id' => $page->id,
            'locale' => 'en',
            'page_title' => 'Test About Us Page',
            'url_key' => 'test-about-us',
            'html_content' => '<p>This is a test about us page content</p>',
            'meta_title' => 'Test About Us',
            'meta_description' => 'Test meta description',
            'meta_keywords' => 'test, about, us',
        ]);

        return compact('page', 'translation', 'channel');
    }
}
