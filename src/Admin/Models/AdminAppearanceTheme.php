<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\GraphQl\Query;
use ApiPlatform\Metadata\GraphQl\QueryCollection;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\AdminAppearanceSectionDiscardInput;
use Webkul\BagistoApi\Admin\Dto\AdminAppearanceSectionPublishInput;
use Webkul\BagistoApi\Admin\Dto\AdminAppearanceThemeActivateInput;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\Resolver\AdminAppearanceThemeQueryResolver;
use Webkul\BagistoApi\Admin\State\AdminAppearanceSectionDiscardProcessor;
use Webkul\BagistoApi\Admin\State\AdminAppearanceSectionPublishProcessor;
use Webkul\BagistoApi\Admin\State\AdminAppearanceThemeActivateProcessor;
use Webkul\BagistoApi\Admin\State\AdminAppearanceThemeCollectionProvider;
use Webkul\BagistoApi\Admin\State\AdminAppearanceThemeItemProvider;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminAppearanceTheme',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new GetCollection(
            uriTemplate: '/appearance/themes',
            provider: AdminAppearanceThemeCollectionProvider::class,
            paginationEnabled: false,
            openapi: new Model\Operation(
                tags: ['Admin Appearance: Themes'],
                summary: 'List Themes',
                description: 'Every theme this installation knows about — installed ones and the ones available to install — with the channels each is active on. Active themes come first.',
                responses: [
                    '200' => new Model\Response(
                        description: 'The theme gallery.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'code' => 'default',
                                        'name' => 'Default',
                                        'author' => 'Bagisto',
                                        'version' => '2.4.10',
                                        'url' => null,
                                        'demoUrl' => null,
                                        'screenshot' => 'http://localhost:8000/themes/admin/default/images/default.png',
                                        'rating' => null,
                                        'tags' => [],
                                        'description' => 'The theme Bagisto ships with.',
                                        'isInstalled' => true,
                                        'status' => 'active',
                                        'activeOn' => [[
                                            'id' => 1,
                                            'name' => 'Default',
                                        ]],
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new Get(
            uriTemplate: '/appearance/themes/{code}',
            provider: AdminAppearanceThemeItemProvider::class,
            openapi: new Model\Operation(
                tags: ['Admin Appearance: Themes'],
                summary: 'Get a Theme',
                description: 'One theme from the gallery by its code, installed or not, with whether it is installed, its status and the channels it is active on. Requires the `appearance.themes` permission; an unknown code answers `404`.',
                parameters: [
                    new Model\Parameter('code', 'path', 'Theme code', true, schema: [
                        'type' => 'string',
                        'example' => 'default',
                    ]),
                ],
                responses: [
                    '200' => new Model\Response(
                        description: 'The theme.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'code' => 'default',
                                    'name' => 'Default',
                                    'author' => 'Bagisto',
                                    'version' => '2.4.10',
                                    'url' => null,
                                    'demoUrl' => null,
                                    'screenshot' => 'http://localhost:8000/themes/admin/default/images/default.png',
                                    'rating' => null,
                                    'tags' => [],
                                    'description' => 'The theme Bagisto ships with.',
                                    'isInstalled' => true,
                                    'status' => 'active',
                                    'activeOn' => [[
                                        'id' => 1,
                                        'name' => 'Default',
                                    ]],
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Theme not found.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [
        new Query(
            resolver: AdminAppearanceThemeQueryResolver::class,
            args: ['code' => ['type' => 'String!']],
            description: 'One theme from the gallery by its `code`, installed or not, with its status and the channels it is active on. Requires the `appearance.themes` permission.',
        ),
        new QueryCollection(
            provider: AdminAppearanceThemeCollectionProvider::class,
            description: 'The theme gallery as a plain list (not paginated): every installed theme and every theme available to install, active themes first. Requires the `appearance.themes` permission.',
            paginationEnabled: false,
        ),
        new Mutation(
            name: 'discardSections',
            args: [
                'channel' => ['type' => 'Int', 'description' => 'Channel being discarded; defaults to the current channel.'],
                'code' => ['type' => 'String', 'description' => 'Theme whose staged edits are being discarded.'],
            ],
            input: AdminAppearanceSectionDiscardInput::class,
            output: AdminAppearanceSectionDiscard::class,
            read: false,
            processor: AdminAppearanceSectionDiscardProcessor::class,
        ),
        new Mutation(
            name: 'publishSections',
            args: [
                'channel' => ['type' => 'Int', 'description' => 'Channel being published; defaults to the current channel.'],
                'code' => ['type' => 'String', 'description' => 'Theme whose staged edits are being published.'],
            ],
            input: AdminAppearanceSectionPublishInput::class,
            output: AdminAppearanceSectionPublish::class,
            read: false,
            processor: AdminAppearanceSectionPublishProcessor::class,
        ),
        new Mutation(
            name: 'activate',
            args: [
                'channelIds' => ['type' => 'Iterable', 'description' => 'Channels the theme is applied to.'],
                'code' => ['type' => 'String', 'description' => 'Theme code to activate.'],
            ],
            input: AdminAppearanceThemeActivateInput::class,
            output: AdminAppearanceThemeActivate::class,
            read: false,
            processor: AdminAppearanceThemeActivateProcessor::class,
        ),
    ],
)]
class AdminAppearanceTheme
{
    use AcceptsCamelCaseWrites;

    /**
     * The code.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?string $code = null;

    /**
     * The name.
     */
    public ?string $name = null;

    /**
     * The author.
     */
    public ?string $author = null;

    /**
     * The version.
     */
    public ?string $version = null;

    /**
     * The url.
     */
    public ?string $url = null;

    /**
     * The demo url.
     */
    public ?string $demo_url = null;

    /**
     * The screenshot.
     */
    public ?string $screenshot = null;

    /**
     * The rating.
     */
    public ?string $rating = null;

    /**
     * The tags that describe the theme in the gallery.
     *
     * @var array<int, string>
     */
    public array $tags = [];

    /**
     * The description.
     */
    public ?string $description = null;

    /**
     * The is installed.
     */
    public ?bool $is_installed = null;

    /**
     * The theme status: active, installed or available.
     */
    public ?string $status = null;

    /**
     * Channels currently running this theme.
     *
     * @var array<int, array<string, mixed>>
     */
    public array $active_on = [];

    /**
     * The message.
     */
    public ?string $message = null;
}
