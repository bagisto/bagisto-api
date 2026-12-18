<?php

namespace Webkul\BagistoApi\Dto;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Serializer\Annotation\Groups;

class CheckoutAddressOutput
{
    /**
     * The id.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?int $id = null;

    /**
     * The cart token.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $cart_token = null;

    /**
     * The customer id.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?int $customer_id = null;

    /**
     * The billing first name.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_first_name = null;

    /**
     * The billing last name.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_last_name = null;

    /**
     * The billing email.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_email = null;

    /**
     * The billing company name.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_company_name = null;

    /**
     * The billing VAT id.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_vat_id = null;

    /**
     * The billing address.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_address = null;

    /**
     * The billing country.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_country = null;

    /**
     * The billing state.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_state = null;

    /**
     * The billing city.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_city = null;

    /**
     * The billing postcode.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_postcode = null;

    /**
     * The billing phone number.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $billing_phone_number = null;

    /**
     * The shipping first name.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_first_name = null;

    /**
     * The shipping last name.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_last_name = null;

    /**
     * The shipping email.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_email = null;

    /**
     * The shipping company name.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_company_name = null;

    /**
     * The shipping address.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_address = null;

    /**
     * The shipping country.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_country = null;

    /**
     * The shipping state.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_state = null;

    /**
     * The shipping city.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_city = null;

    /**
     * The shipping postcode.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_postcode = null;

    /**
     * The shipping phone number.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $shipping_phone_number = null;

    /**
     * The success.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?bool $success = null;

    /**
     * The message.
     */
    #[Groups(['query', 'mutation'])]
    #[ApiProperty(readable: true, writable: false)]
    public ?string $message = null;
}
