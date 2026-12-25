<?php

namespace Webkul\BagistoApi\Admin\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites;
use Webkul\BagistoApi\Admin\State\AdminAppearanceSectionMediaProcessor;

#[ApiResource(
    routePrefix: '/api/admin',
    shortName: 'AdminAppearanceSectionMedia',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Post(
            uriTemplate: '/appearance/sections/{id}/media',
            inputFormats: ['multipart' => ['multipart/form-data']],
            deserialize: false,
            read: false,
            validate: false,
            processor: AdminAppearanceSectionMediaProcessor::class,
            openapi: new Model\Operation(
                tags: ['Admin Appearance: Sections'],
                summary: 'Upload Media for a Section',
                description: 'Stores one image or video against the section and returns the path to record in its options. Send `multipart/form-data` with a `file` field. Requires the `appearance.sections.edit` permission.',
                parameters: [
                    new Model\Parameter('id', 'path', 'Section ID', true, schema: ['type' => 'integer']),
                ],
                requestBody: new Model\RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'multipart/form-data' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['file'],

                                'properties' => [
                                    'file' => [
                                        'type' => 'string',
                                        'format' => 'binary',
                                        'description' => 'An image (bmp, jpeg, jpg, png, webp) or a video (mp4, webm, ogg) of at most 50 MB.',
                                        'example' => 'banner.webp',
                                    ],
                                ],
                            ],
                        ],
                    ]),
                ),
                responses: [
                    '201' => new Model\Response(
                        description: 'Media stored.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'sectionId' => 3,
                                    'path' => 'themes/default/sections/3/banner.webp',
                                    'type' => 'image',
                                    'message' => 'Media uploaded successfully.',
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Model\Response(description: 'Section not found.'),
                    '422' => new Model\Response(description: 'No file supplied, or the file is not an allowed image or video, or is larger than 50 MB.'),
                ],
            ),
        ),
    ],
    graphQlOperations: [],
)]
class AdminAppearanceSectionMedia
{
    use AcceptsCamelCaseWrites;

    /**
     * The section id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public ?int $section_id = null;

    /**
     * The path.
     */
    public ?string $path = null;

    /**
     * The media type: image or video.
     */
    public ?string $type = null;

    /**
     * The message.
     */
    public ?string $message = null;
}
