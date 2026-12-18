<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Request;
use Webkul\BagistoApi\Dto\CheckoutAddressOutput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Facades\CartTokenFacade;
use Webkul\BagistoApi\Facades\TokenHeaderFacade;
use Webkul\BagistoApi\State\Concerns\ResolvesCartToken;

class CheckoutAddressProvider implements ProviderInterface
{
    use ResolvesCartToken;

    /**
     * Create a new instance.
     */
    public function __construct() {}

    /**
     * Provide address data from BagistoApi context.
     */
    public function provide(
        Operation $operation,
        array $uriVariables = [],
        array $context = []
    ): object|array|null {
        return $this->provideForCart(Request::instance() ?? ($context['request'] ?? null));
    }

    /**
     * Provide the addresses of the cart identified by the bearer token.
     */
    public function provideForCart(?HttpRequest $request = null): CheckoutAddressOutput
    {
        $request ??= Request::instance();

        $token = $request ? TokenHeaderFacade::getAuthorizationBearerToken($request) : null;

        if (! $token) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.cart.authentication-required'));
        }

        $cart = CartTokenFacade::getCartByToken($token);

        if (! $cart) {
            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.cart.invalid-token'));
        }

        return $this->buildAddressOutput($cart);
    }

    /**
     * Build address output from cart.
     */
    private function buildAddressOutput($cart): CheckoutAddressOutput
    {
        $output = new CheckoutAddressOutput;

        $output->id = $cart->id;
        $output->cart_token = $this->resolveCartToken($cart);
        $output->customer_id = $cart->customer_id;

        $billingAddress = $cart->billing_address;
        if ($billingAddress) {
            $output->billing_first_name = $billingAddress->first_name;
            $output->billing_last_name = $billingAddress->last_name;
            $output->billing_email = $billingAddress->email;
            $output->billing_company_name = $billingAddress->company_name;
            $output->billing_vat_id = $billingAddress->vat_id;
            $output->billing_address = $billingAddress->address;
            $output->billing_country = $billingAddress->country;
            $output->billing_state = $billingAddress->state;
            $output->billing_city = $billingAddress->city;
            $output->billing_postcode = $billingAddress->postcode;
            $output->billing_phone_number = $billingAddress->phone;
        }

        $shippingAddress = $cart->shipping_address;
        if ($shippingAddress) {
            $output->shipping_first_name = $shippingAddress->first_name;
            $output->shipping_last_name = $shippingAddress->last_name;
            $output->shipping_email = $shippingAddress->email;
            $output->shipping_company_name = $shippingAddress->company_name;
            $output->shipping_address = $shippingAddress->address;
            $output->shipping_country = $shippingAddress->country;
            $output->shipping_state = $shippingAddress->state;
            $output->shipping_city = $shippingAddress->city;
            $output->shipping_postcode = $shippingAddress->postcode;
            $output->shipping_phone_number = $shippingAddress->phone;
        }

        $output->success = true;
        $output->message = __('bagistoapi::app.graphql.address.retrieved');

        return $output;
    }
}
