<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ApiResource(
    routePrefix: '/api/shop',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Get(
            openapi: new Operation(
                tags: ['Product Types'],
                summary: 'Get a Downloadable Sample Translation by ID',
                description: 'Returns a single locale-specific translation row (`title`) for a downloadable sample. Referenced from `/api/shop/products/{id}/downloadable-samples` responses via the `translations` IRI list.',
                responses: [
                    '200' => new Response(
                        description: 'The downloadable sample translation.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 1,
                                    'locale' => 'en',
                                    'title' => 'Sample file',
                                    'downloadableSample' => null,
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(
                        description: 'Translation not found.',
                    ),
                ],
            ),
        ),
        new GetCollection(
            openapi: new Operation(
                tags: ['Product Types'],
                summary: 'List Downloadable Sample Translations',
                description: 'Lists all downloadable sample translation rows. Use the parent product\'s `downloadable-samples` sub-resource to scope to one product.',
                responses: [
                    '200' => new Response(
                        description: 'List of downloadable sample translations.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 1,
                                        'locale' => 'en',
                                        'title' => 'Sample file',
                                        'downloadableSample' => null,
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: []
)]
class ProductDownloadableSampleTranslation extends Model
{
    /**
     * The table.
     */
    protected $table = 'product_downloadable_sample_translations';

    /**
     * The timestamps.
     */
    public $timestamps = false;

    /**
     * The fillable.
     */
    protected $fillable = ['title', 'product_downloadable_sample_id', 'locale'];

    /**
     * Downloadable sample.
     */
    public function downloadableSample(): BelongsTo
    {
        return $this->belongsTo(ProductDownloadableSample::class, 'product_downloadable_sample_id');
    }

    /**
     * Get title.
     */
    #[ApiProperty(writable: true, readable: true)]
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * Set title.
     */
    public function setTitle(?string $value): void
    {
        $this->title = $value;
    }
}
