<?php

namespace Webkul\BagistoApi\Dto;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Serializer\Annotation\Groups;

class ReorderOutput
{
    /**
     * The order id.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $id = null;

    /**
     * Whether the action succeeded.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?bool $success = null;

    /**
     * The result message.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $message = null;

    /**
     * The order id.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $order_id = null;

    /**
     * How many items were added to the cart.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $items_added_count = null;

    /**
     * The output keyed by its API field names, which the order resource serializes as is.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'success' => $this->success,
            'message' => $this->message,
            'orderId' => $this->order_id,
            'itemsAddedCount' => $this->items_added_count,
        ];
    }
}
