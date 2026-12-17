<?php

namespace Webkul\BagistoApi\Dto;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Serializer\Annotation\Groups;

class CheckoutPaymentSessionOutput
{
    /**
     * The cart id.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $id = null;

    /**
     * Whether the payment was started.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public bool $success = false;

    /**
     * The cart the payment is for.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?int $cart_id = null;

    /**
     * The payment method the cart pays with.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $method = null;

    /**
     * How to hand the customer to the gateway: redirect, form or sdk.
     */
    #[ApiProperty(readable: true, writable: false, schema: ['type' => 'string', 'enum' => ['redirect', 'form', 'sdk']])]
    #[Groups(['mutation'])]
    public ?string $type = null;

    /**
     * The payment reference to send to the confirmation.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $reference = null;

    /**
     * The Stripe Checkout Session id, which the confirmation also accepts.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $session_id = null;

    /**
     * The gateway page to open, for redirect payments.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $redirect_url = null;

    /**
     * The gateway URL to post the form fields to, for form payments.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $form_action = null;

    /**
     * The fields to post to the gateway, for form payments.
     */
    #[ApiProperty(readable: true, writable: false, schema: ['type' => 'object', 'nullable' => true, 'additionalProperties' => true])]
    #[Groups(['mutation'])]
    public ?array $form_fields = null;

    /**
     * The options to open the gateway SDK with, for sdk payments.
     */
    #[ApiProperty(readable: true, writable: false, schema: ['type' => 'object', 'nullable' => true, 'additionalProperties' => true])]
    #[Groups(['mutation'])]
    public ?array $sdk_data = null;

    /**
     * The page the WebView reaches once the gateway reports the payment paid.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $success_url = null;

    /**
     * The page the WebView reaches when the payment failed or was cancelled.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public ?string $failure_url = null;

    /**
     * Human-readable result of the call.
     */
    #[ApiProperty(readable: true, writable: false)]
    #[Groups(['mutation'])]
    public string $message = '';
}
