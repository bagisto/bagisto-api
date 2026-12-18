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
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\BagistoApi\Admin\Dto\AdminSettingsThemeCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminSettingsThemeMassDeleteInput;
use Webkul\BagistoApi\Admin\Dto\AdminSettingsThemeMassUpdateStatusInput;
use Webkul\BagistoApi\Admin\Dto\AdminSettingsThemeRestDto;
use Webkul\BagistoApi\Admin\Dto\AdminSettingsThemeUpdateInput;
use Webkul\BagistoApi\Admin\State\AdminSettingsThemeCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminSettingsThemeItemProvider;
use Webkul\BagistoApi\Admin\State\AdminSettingsThemeMassDeleteProcessor;
use Webkul\BagistoApi\Admin\State\AdminSettingsThemeMassUpdateStatusProcessor;
use Webkul\BagistoApi\Admin\State\AdminSettingsThemeProcessor;
use Webkul\BagistoApi\Admin\State\AdminSettingsThemeWriteProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminSettingsTheme',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/settings/themes',
            input: AdminSettingsThemeCreateInput::class,
            output: AdminSettingsThemeRestDto::class,
            processor: AdminSettingsThemeProcessor::class,
            status: 201,
            openapi: new Model\Operation(
                tags: ['Admin Settings: Themes'],
                summary: 'Create a Theme Customization',
                description: 'Step-1 create: name, sort_order, type, channel_id, theme_code. Per-locale `options` are configured via PUT.',
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['name', 'sort_order', 'type', 'channel_id', 'theme_code'],

                                'properties' => [
                                    'name' => [
                                        'type' => 'string',
                                        'example' => 'Homepage Banner',
                                    ],

                                    'sort_order' => [
                                        'type' => 'integer',
                                        'example' => 1,
                                    ],

                                    'type' => [
                                        'type' => 'string',
                                        'enum' => ['product_carousel', 'category_carousel', 'static_content', 'image_carousel', 'footer_links', 'services_content'],
                                        'example' => 'image_carousel',
                                    ],

                                    'channel_id' => [
                                        'type' => 'integer',
                                        'example' => 1,
                                    ],

                                    'theme_code' => [
                                        'type' => 'string',
                                        'example' => 'default',
                                    ],

                                    'status' => [
                                        'type' => 'boolean',
                                        'example' => true,
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(description: 'Theme customization created.'),
                    '422' => new Model\Response(description: 'Validation failure (missing field, invalid type, unknown channel_id).'),
                ],
            ),
        ),
        new Put(
            uriTemplate: '/settings/themes/{id}',
            input: AdminSettingsThemeUpdateInput::class,
            provider: AdminSettingsThemeWriteProvider::class,
            processor: AdminSettingsThemeProcessor::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Settings: Themes'],
                summary: 'Update a Theme Customization',
                description: 'Updates a theme customization. Pass `locale` + `options` to write per-locale options.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Theme customization ID.', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',

                                'properties' => [
                                    'name' => ['type' => 'string'],
                                    'sort_order' => ['type' => 'integer'],
                                    'type' => ['type' => 'string'],
                                    'channel_id' => ['type' => 'integer'],
                                    'theme_code' => ['type' => 'string'],
                                    'status' => ['type' => 'boolean'],

                                    'locale' => [
                                        'type' => 'string',
                                        'example' => 'en',
                                    ],

                                    'options' => ['type' => 'object'],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '200' => new Model\Response(description: 'Theme updated.'),
                    '404' => new Model\Response(description: 'Theme not found.'),
                    '422' => new Model\Response(description: 'Validation failure.'),
                ],
            ),
        ),
        new Delete(
            uriTemplate: '/settings/themes/{id}',
            provider: AdminSettingsThemeWriteProvider::class,
            processor: AdminSettingsThemeProcessor::class,
            requirements: ['id' => '\d+'],
            status: 200,
            openapi: new Model\Operation(
                tags: ['Admin Settings: Themes'],
                summary: 'Delete a Theme Customization',
                parameters: [
                    new Model\Parameter('id', 'path', 'Theme customization ID.', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(description: 'Theme deleted.'),
                    '404' => new Model\Response(description: 'Theme not found.'),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/settings/themes/{id}',
            provider: AdminSettingsThemeItemProvider::class,
            output: AdminSettingsThemeRestDto::class,
            requirements: ['id' => '\d+'],
            openapi: new Model\Operation(
                tags: ['Admin Settings: Themes'],
                summary: 'Get a Theme Customization',
                parameters: [
                    new Model\Parameter('id', 'path', 'Theme customization ID.', true, schema: ['type' => 'integer']),
                ],
                responses: [
                    '200' => new Model\Response(description: 'Single theme row with per-locale translations inlined.'),
                    '404' => new Model\Response(description: 'Theme not found.'),
                ],
            ),
        ),
        new GetCollection(
            uriTemplate: '/settings/themes',
            provider: AdminSettingsThemeCollectionProvider::class,
            output: AdminSettingsThemeRestDto::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Settings: Themes'],
                summary: 'List Theme Customizations',
                description: 'Paginated, filterable, sortable list of theme customizations. Returns a `{ data, meta }` envelope.',
                parameters: [
                    new Model\Parameter('page', 'query', 'Page number (1-based).', false, schema: ['type' => 'integer']),
                    new Model\Parameter('per_page', 'query', 'Items per page (default 10, max 50).', false, schema: ['type' => 'integer']),
                    new Model\Parameter('name', 'query', 'Filter by name (partial match).', false, schema: ['type' => 'string']),
                    new Model\Parameter('type', 'query', 'Filter by type (exact).', false, schema: ['type' => 'string']),
                    new Model\Parameter('theme_code', 'query', 'Filter by theme_code (exact).', false, schema: ['type' => 'string']),
                    new Model\Parameter('channel_id', 'query', 'Filter by channel id.', false, schema: ['type' => 'integer']),
                    new Model\Parameter('status', 'query', 'Filter by status (0/1).', false, schema: ['type' => 'integer']),
                    new Model\Parameter('sort', 'query', 'Sort column.', false, schema: [
                        'type' => 'string',
                        'enum' => ['id', 'name', 'type', 'sort_order', 'theme_code', 'channel_id', 'status'],
                    ]),
                    new Model\Parameter('order', 'query', 'Sort direction.', false, schema: [
                        'type' => 'string',
                        'enum' => ['asc', 'desc'],
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(description: 'Paginated list in a `{ data, meta }` envelope.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new QueryCollection(
            provider: AdminSettingsThemeCollectionProvider::class,
            paginationType: 'cursor',
            extraArgs: [
                'name' => ['type' => 'String'],
                'type' => ['type' => 'String'],
                'theme_code' => ['type' => 'String'],
                'channel_id' => ['type' => 'Int'],
                'status' => ['type' => 'Int'],
                'sort' => ['type' => 'String'],
                'order' => ['type' => 'String'],
            ],
            description: 'Lists the theme customizations with cursor pagination.',
        ),
        new Query(
            provider: AdminSettingsThemeItemProvider::class,
            description: 'Admin settings theme customization detail by id.',
        ),
        new Mutation(
            name: 'create',
            input: AdminSettingsThemeCreateInput::class,
            processor: AdminSettingsThemeProcessor::class,
            description: 'Create a theme customization.',
        ),
        new Mutation(
            name: 'update',
            input: AdminSettingsThemeUpdateInput::class,
            processor: AdminSettingsThemeProcessor::class,
            description: 'Update a theme customization.',
        ),
        new Mutation(
            name: 'delete',
            input: AdminSettingsThemeUpdateInput::class,
            processor: AdminSettingsThemeProcessor::class,
            description: 'Delete a theme customization.',
        ),
        new Mutation(
            name: 'massDelete',
            args: [
                'indices' => ['type' => 'Iterable', 'description' => 'Array of theme customization IDs to delete.'],
            ],
            input: AdminSettingsThemeMassDeleteInput::class,
            output: AdminSettingsThemeMassDelete::class,
            read: false,
            processor: AdminSettingsThemeMassDeleteProcessor::class,
            description: 'Mass-delete theme customizations.',
        ),
        new Mutation(
            name: 'massUpdateStatus',
            args: [
                'indices' => ['type' => 'Iterable', 'description' => 'Array of theme customization IDs.'],
                'value' => ['type' => 'Int', 'description' => 'New status value (0 or 1).'],
            ],
            input: AdminSettingsThemeMassUpdateStatusInput::class,
            output: AdminSettingsThemeMassUpdateStatus::class,
            read: false,
            processor: AdminSettingsThemeMassUpdateStatusProcessor::class,
            description: 'Mass-update status of theme customizations.',
        ),
    ],
)]
class AdminSettingsTheme extends EloquentModel
{
    /**
     * The table that stores the theme customizations.
     *
     * @var string
     */
    protected $table = 'theme_customizations';

    /**
     * The native types the theme customization attributes are cast to.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'int',
        'sort_order' => 'int',
        'status' => 'bool',
        'channel_id' => 'int',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The computed attributes appended when the theme customization is serialized.
     *
     * @var array
     */
    protected $appends = [
        'message',
    ];

    /**
     * The action message.
     */
    public ?string $actionMessage = null;

    /**
     * Get id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Get message attribute.
     */
    #[ApiProperty(writable: false, example: 'Theme customization deleted successfully.')]
    public function getMessageAttribute(): ?string
    {
        return $this->actionMessage;
    }

    /**
     * Per-locale translations, exposed as a GraphQL connection.
     */
    #[ApiProperty(writable: false)]
    public function translations(): HasMany
    {
        return $this->hasMany(AdminSettingsThemeTranslationRef::class, 'theme_customization_id');
    }
}
