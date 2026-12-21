<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use Webkul\Attribute\Models\AttributeFamily as BaseAttributeFamily;

#[ApiResource(operations: [], graphQlOperations: [])]
class AttributeFamily extends BaseAttributeFamily
{
    /**
     * Hide `configurable_attributes`, an accessor returning models that API Platform types as `String`,
     * so selecting it threw; code that calls the accessor directly still can.
     *
     * @var list<string>
     */
    protected $hidden = ['configurable_attributes'];

    /**
     * Get id.
     */
    #[ApiProperty(identifier: true, writable: false)]
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Keep core's query-builder accessors out of the schema: API Platform types them `String` and
     * serialising one throws, so every query selecting them returned a 500.
     */
    #[ApiProperty(readable: false, writable: false)]
    public function custom_attributes()
    {
        return parent::custom_attributes();
    }

    /**
     * Get configurable attributes attribute.
     */
    #[ApiProperty(readable: false, writable: false)]
    public function getConfigurableAttributesAttribute()
    {
        return parent::getConfigurableAttributesAttribute();
    }
}
