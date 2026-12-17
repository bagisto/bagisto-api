<?php

namespace Webkul\BagistoApi\Dto;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Serializer\Annotation\Groups;

class CheckoutPaymentConfirmationOutput
{
    /**
     * The cart id.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $id = null;

    /**
     * Whether the payment is confirmed and the order exists.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public bool $success = false;

    /**
     * The cart that was paid for.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $cart_id = null;

    /**
     * The order placed for the cart.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $order_id = null;

    /**
     * The order number the storefront shows.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $order_increment_id = null;

    /**
     * The order status.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $status = null;

    /**
     * Whether the gateway reported the payment: success or pending.
     */
    #[ApiProperty(readable: true, writable: false, schema: ['type' => 'string', 'enum' => ['success', 'pending']])]
    #[Groups(['mutation'])]
    public ?string $payment_status = null;

    /**
     * Human-readable result of the confirmation.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public string $message = '';
}
