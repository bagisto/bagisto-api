<?php

namespace Webkul\BagistoApi\Dto;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Serializer\Annotation\Groups;

class DeleteAllOutput
{
    /**
     * The id of the customer whose items were deleted.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $id = null;

    /**
     * The result message.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $message = null;

    /**
     * How many items were deleted.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $deleted_count = null;

    /**
     * Create a new instance.
     */
    public function __construct(?string $message = null, ?int $deletedCount = null, ?int $id = null)
    {
        $this->message = $message;
        $this->deleted_count = $deletedCount;
        $this->id = $id;
    }

    /**
     * The output keyed by its API field names, which the resources it is returned from serialize as is.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'message' => $this->message,
            'deletedCount' => $this->deleted_count,
        ];
    }
}
