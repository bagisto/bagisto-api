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
                summary: 'Get a Downloadable Link Translation by ID',
                description: 'Returns a single locale-specific translation row (`title`) for a downloadable link. Referenced from `/api/shop/products/{id}/downloadable-links` responses via the `translations` IRI list.',
                responses: [
                    '200' => new Response(
                        description: 'Downloadable link translation.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 2,
                                    'locale' => 'en',
                                    'title' => 'Full eBook PDF',
                                    'downloadableLink' => null,
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(
                        description: 'Translation not found.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => ['message' => 'Translation not found.'],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
        new GetCollection(
            openapi: new Operation(
                tags: ['Product Types'],
                summary: 'List Downloadable Link Translations',
                description: 'Lists all downloadable link translation rows. Use the parent product\'s `downloadable-links` sub-resource to scope to one product.',
                responses: [
                    '200' => new Response(
                        description: 'Downloadable link translations list.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 2,
                                        'locale' => 'en',
                                        'title' => 'Full eBook PDF',
                                        'downloadableLink' => null,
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
class ProductDownloadableLinkTranslation extends Model
{
    /**
     * The table.
     */
    protected $table = 'product_downloadable_link_translations';

    /**
     * The timestamps.
     */
    public $timestamps = false;

    /**
     * The fillable.
     */
    protected $fillable = ['title', 'product_downloadable_link_id', 'locale'];

    /**
     * Downloadable link.
     */
    public function downloadableLink(): BelongsTo
    {
        return $this->belongsTo(ProductDownloadableLink::class, 'product_downloadable_link_id');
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
