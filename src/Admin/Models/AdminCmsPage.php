<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\BagistoApi\Admin\Dto\AdminCmsPageCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminCmsPageDetailDto;
use Webkul\BagistoApi\Admin\Dto\AdminCmsPageListDto;
use Webkul\BagistoApi\Admin\Dto\AdminCmsPageMassDeleteInput;
use Webkul\BagistoApi\Admin\Dto\AdminCmsPageUpdateInput;
use Webkul\BagistoApi\Admin\State\AdminCmsPageCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminCmsPageExportProvider;
use Webkul\BagistoApi\Admin\State\AdminCmsPageItemProvider;
use Webkul\BagistoApi\Admin\State\AdminCmsPageMassDeleteProcessor;
use Webkul\BagistoApi\Admin\State\AdminCmsPageProcessor;
use Webkul\BagistoApi\Admin\State\AdminCmsPageWriteProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminCmsPage',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/cms/pages',
            input: AdminCmsPageCreateInput::class,
            output: AdminCmsPageDetailDto::class,
            processor: AdminCmsPageProcessor::class,
            status: 201,
            openapi: new Model\Operation(
                tags: ['Admin CMS: Pages'],
                summary: 'Create a New CMS Page',
                description: 'Works like *CMS → Pages → Create* in the admin panel. Top-level translated fields (page_title, html_content, etc.) are broadcast to every locale by the PageRepository. Validates url_key (required + unique on cms_page_translations + slug regex), page_title, html_content, and channels (non-empty array of existing channel ids).',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['url_key', 'page_title', 'html_content', 'channels'],

                                'properties' => [
                                    'url_key' => [
                                        'type' => 'string',
                                        'example' => 'about-us',
                                    ],

                                    'page_title' => [
                                        'type' => 'string',
                                        'example' => 'About Us',
                                    ],

                                    'html_content' => [
                                        'type' => 'string',
                                        'example' => '<h1>About Us</h1><p>Welcome.</p>',
                                    ],

                                    'channels' => [
                                        'type' => 'array',
                                        'items' => ['type' => 'integer'],
                                        'example' => [1],
                                    ],

                                    'meta_title' => [
                                        'type' => 'string',
                                        'example' => 'About Us',
                                    ],

                                    'meta_keywords' => [
                                        'type' => 'string',
                                        'example' => 'about,us,company',
                                    ],

                                    'meta_description' => [
                                        'type' => 'string',
                                        'example' => 'Learn more about our company.',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'Page created. Returns the same shape as GET /cms/pages/{id}.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 7,
                                    'urlKey' => 'about-us',
                                    'pageTitle' => 'About Us',
                                    'htmlContent' => '<h1>About Us</h1><p>Welcome.</p>',
                                    'metaTitle' => 'About Us',
                                    'metaKeywords' => 'about,us,company',
                                    'metaDescription' => 'Learn more about our company.',
                                    'locale' => 'en',

                                    'translations' => [
                                        [
                                            'locale' => 'en',
                                            'url_key' => 'about-us',
                                            'page_title' => 'About Us',
                                            'html_content' => '<h1>About Us</h1><p>Welcome.</p>',
                                            'meta_title' => 'About Us',
                                            'meta_keywords' => 'about,us,company',
                                            'meta_description' => 'Learn more about our company.',
                                        ],
                                    ],

                                    'channels' => [[
                                        'id' => 1,
                                        'code' => 'default',
                                        'name' => 'Default',
                                    ]],
                                ],
                            ],
                        ]),
                    ),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Put(
            uriTemplate: '/cms/pages/{id}',
            input: AdminCmsPageUpdateInput::class,
            output: AdminCmsPageDetailDto::class,
            provider: AdminCmsPageWriteProvider::class,
            processor: AdminCmsPageProcessor::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin CMS: Pages'],
                summary: 'Update a CMS Page',
                description: 'Works like *CMS → Pages → Edit* in the admin panel. Fields are nested by locale: `<locale>.url_key`, `<locale>.page_title`, `<locale>.html_content` are required. Top-level: `channels` (required), `locale` (required — names which locale block is being updated). url_key uniqueness excludes the current page.',
                parameters: [
                    new Model\Parameter('id', 'path', 'CMS page ID.', true, schema: [
                        'type' => 'integer',
                        'example' => 7,
                    ]),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['locale', 'channels'],

                                'properties' => [
                                    'locale' => [
                                        'type' => 'string',
                                        'example' => 'en',
                                    ],

                                    'channels' => [
                                        'type' => 'array',
                                        'items' => ['type' => 'integer'],
                                        'example' => [1],
                                    ],

                                    'en' => [
                                        'type' => 'object',

                                        'example' => [
                                            'url_key' => 'about-us',
                                            'page_title' => 'About Us (Updated)',
                                            'html_content' => '<h1>About Us</h1><p>Welcome back.</p>',
                                            'meta_title' => 'About Us',
                                            'meta_keywords' => 'about,us,company',
                                            'meta_description' => 'Updated description.',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'Page updated.'),
                    '404' => new Model\Response(description: 'Page not found.'),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/cms/pages/{id}',
            provider: AdminCmsPageWriteProvider::class,
            processor: AdminCmsPageProcessor::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin CMS: Pages'],
                summary: 'Delete a CMS Page',
                description: 'Deletes the CMS page, so its URL stops resolving on the storefront. An unknown ID answers `404`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'CMS page ID.', true, schema: [
                        'type' => 'integer',
                        'example' => 7,
                    ]),
                ],
                responses: [
                    '204' => new Model\Response(description: 'Page deleted.'),
                    '404' => new Model\Response(description: 'Page not found.'),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/cms/pages/{id}',
            requirements: ['id' => '\d+'],
            provider: AdminCmsPageItemProvider::class,
            output: AdminCmsPageDetailDto::class,
            openapi: new Model\Operation(
                tags: ['Admin CMS: Pages'],
                summary: 'Get a CMS Page',
                description: 'One CMS page by ID, with the translation of every locale and the channels it is shown on. An unknown ID answers `404`.',
                parameters: [
                    new Model\Parameter('id', 'path', 'CMS page ID.', true, schema: [
                        'type' => 'integer',
                        'example' => 7,
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Single CMS page with translations and channels inlined.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 7,
                                    'urlKey' => 'about-us',
                                    'pageTitle' => 'About Us',
                                    'htmlContent' => '<h1>About Us</h1>',
                                    'metaTitle' => 'About Us',
                                    'metaKeywords' => 'about,us',
                                    'metaDescription' => 'About us page.',
                                    'locale' => 'en',
                                    'createdAt' => '2026-01-12T08:15:00+00:00',
                                    'updatedAt' => '2026-04-30T14:20:09+00:00',

                                    'translations' => [
                                        [
                                            'locale' => 'en',
                                            'url_key' => 'about-us',
                                            'page_title' => 'About Us',
                                            'html_content' => '<h1>About Us</h1>',
                                            'meta_title' => 'About Us',
                                            'meta_keywords' => 'about,us',
                                            'meta_description' => 'About us page.',
                                        ],
                                    ],

                                    'channels' => [[
                                        'id' => 1,
                                        'code' => 'default',
                                        'name' => 'Default',
                                    ]],
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Page not found.'),
                ],
            ),
        ),
        new GetCollection(
            uriTemplate: '/cms/pages',
            provider: AdminCmsPageCollectionProvider::class,
            output: AdminCmsPageListDto::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin CMS: Pages'],
                summary: 'List CMS Pages',
                description: 'A paginated, filterable and sortable list of CMS pages, as in the admin panel\'s *CMS → Pages* grid.',
                parameters: [
                    new Model\Parameter('page', 'query', 'Page number (1-based).', false, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                    new Model\Parameter('per_page', 'query', 'Items per page (default 10, max 50).', false, schema: [
                        'type' => 'integer',
                        'example' => 10,
                    ]),
                    new Model\Parameter('id', 'query', 'Filter by CMS page ID.', false, schema: [
                        'type' => 'integer',
                        'example' => 7,
                    ]),
                    new Model\Parameter('page_title', 'query', 'Partial page title match.', false, schema: [
                        'type' => 'string',
                        'example' => 'About',
                    ]),
                    new Model\Parameter('url_key', 'query', 'Partial url_key match.', false, schema: [
                        'type' => 'string',
                        'example' => 'about',
                    ]),
                    new Model\Parameter('channel', 'query', 'Filter by channel ID.', false, schema: [
                        'type' => 'integer',
                        'example' => 1,
                    ]),
                    new Model\Parameter('locale', 'query', 'Locale code for translation resolution.', false, schema: [
                        'type' => 'string',
                        'example' => 'en',
                    ]),
                    new Model\Parameter('sort', 'query', 'Sort column.', false, schema: [
                        'type' => 'string',
                        'enum' => ['id', 'page_title', 'url_key', 'created_at'],
                        'example' => 'id',
                    ]),
                    new Model\Parameter('order', 'query', 'Sort direction.', false, schema: [
                        'type' => 'string',
                        'enum' => ['asc', 'desc'],
                        'example' => 'desc',
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'Paginated list of CMS page rows in a `{ data, meta }` envelope.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'data' => [
                                        [
                                            'id' => 7,
                                            'urlKey' => 'about-us',
                                            'pageTitle' => 'About Us',
                                            'channel' => 'default',
                                            'locale' => 'en',
                                            'createdAt' => '2026-01-12T08:15:00+00:00',
                                        ],
                                    ],

                                    'meta' => [
                                        'currentPage' => 1,
                                        'perPage' => 10,
                                        'lastPage' => 3,
                                        'total' => 24,
                                        'from' => 1,
                                        'to' => 10,
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/cms/pages/export',
            provider: AdminCmsPageExportProvider::class,
            outputFormats: [
                'csv' => ['text/csv'],
                'xls' => ['application/vnd.ms-excel'],
                'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            ],
            openapi: new Model\Operation(
                tags: ['Admin CMS: Pages'],
                summary: 'Export CMS Pages as CSV, XLS or XLSX',
                description: 'Downloads the CMS Pages grid as a CSV, XLS or XLSX file, with the same columns as the admin panel listing (ID, Page Title, URL Key, Channel, Locale). Honours the same filters as the listing (`id`, `page_title`, `url_key`, `channel`, `locale`). The response is a binary download, not JSON.',
                parameters: [
                    new Model\Parameter('format', 'query', 'Export format: `csv`, `xls` or `xlsx`. Defaults to `csv`.', false, schema: [
                        'type' => 'string',
                        'enum' => ['csv', 'xls', 'xlsx'],
                        'default' => 'csv',
                    ]),
                    new Model\Parameter('id', 'query', 'Filter by CMS page ID.', false, schema: ['type' => 'integer']),
                    new Model\Parameter('page_title', 'query', 'Partial page title match.', false, schema: ['type' => 'string']),
                    new Model\Parameter('url_key', 'query', 'Partial url_key match.', false, schema: ['type' => 'string']),
                    new Model\Parameter('channel', 'query', 'Filter by channel ID.', false, schema: ['type' => 'integer']),
                    new Model\Parameter('locale', 'query', 'Locale code for translation resolution.', false, schema: ['type' => 'string']),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'The CMS pages export file is downloaded as an attachment.',
                        content: new \ArrayObject([
                            'text/csv' => ['schema' => [
                                'type' => 'string',
                                'format' => 'binary',
                            ]],

                            'application/vnd.ms-excel' => ['schema' => [
                                'type' => 'string',
                                'format' => 'binary',
                            ]],

                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => ['schema' => [
                                'type' => 'string',
                                'format' => 'binary',
                            ]],
                        ]),
                    ),
                    '401' => new Model\Response(description: 'Missing or invalid admin token.'),
                    '403' => new Model\Response(description: 'Admin role lacks permission.'),
                    '422' => new Model\Response(description: 'Unsupported format (csv, xls and xlsx only).'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new QueryCollection(
            provider: AdminCmsPageCollectionProvider::class,
            paginationType: 'cursor',
            extraArgs: [
                'id' => ['type' => 'Int'],
                'page_title' => ['type' => 'String'],
                'url_key' => ['type' => 'String'],
                'channel' => ['type' => 'Int'],
                'locale' => ['type' => 'String'],
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
            description: 'Lists the CMS pages with cursor pagination. The REST form is `GET /api/admin/cms/pages`. The translations and channels relations are field-selectable.',
        ),
        new Query(
            provider: AdminCmsPageItemProvider::class,
            description: 'Admin CMS page detail by id. The translations and channels relations are field-selectable.',
        ),
        new Mutation(
            name: 'create',
            input: AdminCmsPageCreateInput::class,
            processor: AdminCmsPageProcessor::class,
            description: 'Create a new CMS page.',
        ),
        new Mutation(
            name: 'update',
            input: AdminCmsPageUpdateInput::class,
            processor: AdminCmsPageProcessor::class,
            description: 'Update a CMS page. Locale-nested payload.',
        ),
        new Mutation(
            name: 'delete',
            input: AdminCmsPageUpdateInput::class,
            processor: AdminCmsPageProcessor::class,
            description: 'Delete a CMS page.',
        ),
        new Mutation(
            name: 'massDelete',
            args: [
                'indices' => ['type' => 'Iterable', 'description' => 'Array of CMS page IDs to delete.'],
            ],
            input: AdminCmsPageMassDeleteInput::class,
            output: AdminCmsPageMassDelete::class,
            read: false,
            processor: AdminCmsPageMassDeleteProcessor::class,
            description: 'Mass-delete a batch of CMS pages.',
        ),
    ],
)]
class AdminCmsPage extends EloquentModel
{
    /**
     * The table.
     */
    protected $table = 'cms_pages';

    /**
     * The casts.
     */
    protected $casts = [
        'id' => 'int',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The appends.
     */
    protected $appends = [
        'url_key',
        'page_title',
        'html_content',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'locale',
        'channel',
        'preview_url',
        'message',
    ];

    /**
     * Transient action message (e.g. delete confirmation); not a DB column.
     */
    public ?string $actionMessage = null;

    /**
     * Get id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Get message attribute.
     */
    #[ApiProperty(writable: false)]
    public function getMessageAttribute(): ?string
    {
        return $this->actionMessage;
    }

    /**
     * Translations.
     */
    #[ApiProperty(writable: false)]
    public function translations(): HasMany
    {
        return $this->hasMany(AdminCmsPageTranslation::class, 'cms_page_id');
    }

    /**
     * Channels.
     */
    #[ApiProperty(writable: false)]
    public function channels(): BelongsToMany
    {
        return $this->belongsToMany(AdminCmsPageChannel::class, 'cms_page_channels', 'cms_page_id', 'channel_id');
    }

    /**
     * Get url key attribute.
     */
    #[ApiProperty(writable: false)]
    public function getUrlKeyAttribute(): ?string
    {
        return $this->primaryTranslation()?->url_key;
    }

    /**
     * Get page title attribute.
     */
    #[ApiProperty(writable: false)]
    public function getPageTitleAttribute(): ?string
    {
        return $this->primaryTranslation()?->page_title;
    }

    /**
     * Get html content attribute.
     */
    #[ApiProperty(writable: false)]
    public function getHtmlContentAttribute(): ?string
    {
        return $this->primaryTranslation()?->html_content;
    }

    /**
     * Get meta title attribute.
     */
    #[ApiProperty(writable: false)]
    public function getMetaTitleAttribute(): ?string
    {
        return $this->primaryTranslation()?->meta_title;
    }

    /**
     * Get meta keywords attribute.
     */
    #[ApiProperty(writable: false)]
    public function getMetaKeywordsAttribute(): ?string
    {
        return $this->primaryTranslation()?->meta_keywords;
    }

    /**
     * Get meta description attribute.
     */
    #[ApiProperty(writable: false)]
    public function getMetaDescriptionAttribute(): ?string
    {
        return $this->primaryTranslation()?->meta_description;
    }

    /**
     * Get layout attribute.
     */
    #[ApiProperty(writable: false)]
    public function getLayoutAttribute($value): ?string
    {
        return $value;
    }

    /**
     * Get locale attribute.
     */
    #[ApiProperty(writable: false)]
    public function getLocaleAttribute(): ?string
    {
        return $this->primaryTranslation()?->locale;
    }

    /**
     * Get channel attribute.
     */
    #[ApiProperty(writable: false)]
    public function getChannelAttribute(): ?string
    {
        $codes = $this->channels->pluck('code')->filter()->values()->all();

        return $codes ? implode(',', $codes) : null;
    }

    /**
     * Get preview url attribute.
     */
    #[ApiProperty(writable: false)]
    public function getPreviewUrlAttribute(): ?string
    {
        $urlKey = $this->getUrlKeyAttribute();

        if (! $urlKey) {
            return null;
        }

        try {
            return route('shop.cms.page', $urlKey);
        } catch (\Throwable) {
            return rtrim((string) config('app.url'), '/').'/page/'.$urlKey;
        }
    }

    /**
     * Get created at.
     */
    #[ApiProperty(writable: false)]
    public function getCreatedAt(): ?string
    {
        return $this->created_at?->toIso8601String();
    }

    /**
     * Get updated at.
     */
    #[ApiProperty(writable: false)]
    public function getUpdatedAt(): ?string
    {
        return $this->updated_at?->toIso8601String();
    }

    /**
     * Primary translation.
     */
    protected function primaryTranslation(): ?AdminCmsPageTranslation
    {
        $translations = $this->translations;

        return $translations->firstWhere('locale', app()->getLocale())
            ?? $translations->first();
    }
}
