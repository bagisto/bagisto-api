<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GraphQl\Mutation;
use Webkul\BagistoApi\Admin\Dto\AdminConfigurationUpdateInput;
use Webkul\BagistoApi\Admin\State\AdminConfigurationUpdateProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminConfiguration',
    normalizationContext: ['skip_null_values' => false],
    operations: [],
    graphQlOperations: [
        new Mutation(
            name: 'update',
            args: [
                'channel' => ['type' => 'String', 'description' => 'Channel code for channel-based fields.'],
                'locale' => ['type' => 'String', 'description' => 'Locale code for locale-based fields.'],
                'slug' => ['type' => 'String', 'description' => 'Slug of the configuration node being updated, e.g. `sales.order_settings`.'],
                'values' => ['type' => 'Iterable', 'description' => 'Flat map of dotted field codes to values.'],
            ],
            input: AdminConfigurationUpdateInput::class,
            output: AdminConfigurationUpdate::class,
            read: false,
            processor: AdminConfigurationUpdateProcessor::class,
            description: 'Bulk-update configuration. File/image-type fields are REST-only.',
        ),
    ],
)]
class AdminConfiguration {}
