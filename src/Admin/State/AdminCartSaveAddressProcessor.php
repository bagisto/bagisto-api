<?php

namespace Webkul\BagistoApi\Admin\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Webkul\BagistoApi\Admin\Models\AdminCart;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Rules\JoinedAddressLines;
use Webkul\Checkout\Facades\Cart;
use Webkul\Core\Rules\AddressLines;

class AdminCartSaveAddressProcessor implements ProcessorInterface
{
    /**
     * Process.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AdminCart
    {
        $cart = AdminCartGuard::resolve(AdminCartGuard::resolveId($uriVariables, $context));

        $params = $this->mergeParams($data, $context);

        $billing = $params['billing'] ?? null;

        if (
            ! is_array($billing)
            || empty($billing)
        ) {
            throw new InvalidInputException(__('bagistoapi::app.admin.cart.address-required'), 422);
        }

        $params['billing'] = $this->normaliseAddress($billing);
        if (
            ! ($params['billing']['use_for_shipping'] ?? false)
            && isset($params['shipping'])
            && is_array($params['shipping'])
        ) {
            $params['shipping'] = $this->normaliseAddress($params['shipping']);
        }

        $this->validateAddresses($params);

        Cart::setCart($cart);

        if (Cart::hasError()) {
            return AdminCartPresenter::present($cart, false, implode(': ', Cart::getErrors()) ?: __('bagistoapi::app.admin.cart.unknown-error'));
        }

        try {
            Cart::saveAddresses($params);
            Cart::collectTotals();

            return AdminCartPresenter::present(Cart::getCart() ?: $cart, true, __('bagistoapi::app.admin.cart.address-saved'));
        } catch (\Throwable $exception) {
            Log::warning('AdminCart saveAddress failed', [
                'cart_id' => $cart->id,
                'error' => $exception->getMessage(),
            ]);

            return AdminCartPresenter::present(Cart::getCart() ?: $cart, false, $exception->getMessage() ?: __('bagistoapi::app.admin.cart.unknown-error'));
        }
    }

    /**
     * Merge params.
     */
    protected function mergeParams(mixed $data, array $context): array
    {
        $params = request()->all();

        if (
            ! empty($context['args']['input'])
            && is_array($context['args']['input'])
        ) {
            foreach ($context['args']['input'] as $field => $value) {
                if (
                    $value !== null
                    && $field !== 'cartId'
                ) {
                    $params[$field] = $value;
                }
            }
        }

        if (is_object($data)) {
            foreach (['billing', 'shipping'] as $key) {
                if (! empty($data->{$key})) {
                    $params[$key] = $data->{$key};
                }
            }
        }

        return $params;
    }

    /**
     * Require the admin CartAddressRequest fields and bound them to their columns, for billing and for
     * shipping unless use_for_shipping is set.
     */
    protected function validateAddresses(array $params): void
    {
        $rules = $this->addressRules('billing');

        if (! ($params['billing']['use_for_shipping'] ?? false)) {
            $rules += $this->addressRules('shipping');
        }

        $validator = Validator::make($params, $rules);

        if ($validator->fails()) {
            $field = (string) ($validator->errors()->keys()[0] ?? '');

            $message = isset($validator->failed()[$field]['Required'])
                ? __('bagistoapi::app.admin.cart.address-incomplete', ['field' => str_replace(['.', '_'], ' ', $field)])
                : $validator->errors()->first();

            throw new InvalidInputException($message, 422);
        }
    }

    /**
     * Validation rules for the billing or shipping address of the given type.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function addressRules(string $type): array
    {
        return [
            "{$type}.company_name" => ['nullable', 'max:255'],
            "{$type}.vat_id" => ['nullable', 'max:255'],
            "{$type}.first_name" => ['required', 'max:255'],
            "{$type}.last_name" => ['required', 'max:255'],
            "{$type}.email" => ['required', 'max:255'],
            "{$type}.address" => ['required', 'array', 'min:1', class_exists(AddressLines::class) ? new AddressLines : new JoinedAddressLines],
            "{$type}.city" => ['required', 'max:255'],
            "{$type}.country" => ['required', 'max:255'],
            "{$type}.state" => ['required', 'max:255'],
            "{$type}.postcode" => ['required', 'max:255'],
            "{$type}.phone" => ['required', 'max:255'],
        ];
    }

    /**
     * Convert camelCase address keys to snake_case for the cart facade.
     */
    protected function normaliseAddress(array $address): array
    {
        $map = [
            'firstName' => 'first_name',
            'lastName' => 'last_name',
            'companyName' => 'company_name',
            'useForShipping' => 'use_for_shipping',
            'addressId' => 'address_id',
        ];

        foreach ($map as $camel => $snake) {
            if (
                array_key_exists($camel, $address)
                && ! array_key_exists($snake, $address)
            ) {
                $address[$snake] = $address[$camel];
                unset($address[$camel]);
            }
        }

        if (
            isset($address['address'])
            && is_string($address['address'])
        ) {
            $address['address'] = [$address['address']];
        }

        return $address;
    }
}
