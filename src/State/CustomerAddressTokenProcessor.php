<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Webkul\BagistoApi\Dto\CustomerAddressInput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Facades\TokenHeaderFacade;
use Webkul\BagistoApi\Repositories\CustomerAddressRepository;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\Core\Rules\AddressLines;
use Webkul\Customer\Models\Customer;
use Webkul\Customer\Models\CustomerAddress as AddressModel;

class CustomerAddressTokenProcessor implements ProcessorInterface
{
    /**
     * Route an address operation to add, update or delete.
     */
    public function process(
        mixed $data,
        Operation $operation,
        array $uriVariables = [],
        array $context = []
    ): mixed {
        $request = Request::instance() ?? ($context['request'] ?? null);
        $operationName = $operation->getName();

        if (
            $data instanceof CustomerAddressInput
            && $request
            && in_array($request->method(), ['POST', 'PUT', 'PATCH'])
        ) {
            $this->fillFromRequestBody($data, $request->json()->all());
        }

        $token = TokenHeaderFacade::getAuthorizationBearerToken($request);

        if (! $token) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.address.authentication-required'));
        }

        if (isset($uriVariables['id'])) {
            $data->addressId = (int) $uriVariables['id'];
        }

        $customer = $this->getCustomerFromToken($token);

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.address.invalid-token'));
        }

        if (
            $operation instanceof Delete
            || $operationName === 'delete'
        ) {
            return $this->handleDelete($customer, $data);
        }

        if ($operationName === 'update') {
            return $this->handleUpdate($customer, $data);
        }

        if (
            $operationName === 'create'
            || $operation instanceof Post
            || $operation instanceof Put
        ) {
            return $this->handleAddUpdate($customer, $data);
        }

        throw new InvalidInputException(__('bagistoapi::app.graphql.address.unknown-operation'));
    }

    /**
     * The deserializer may leave camelCase DTO properties empty, so fill them from the raw body.
     */
    private function fillFromRequestBody(CustomerAddressInput $data, array $body): void
    {
        foreach ($body as $key => $value) {
            $camelKey = lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $key))));

            if (
                property_exists($data, $camelKey)
                && $data->$camelKey === null
            ) {
                $data->$camelKey = $value;
            }
        }
    }

    /**
     * Update the address when an id is given, otherwise add a new one.
     */
    private function handleAddUpdate(Customer $customer, CustomerAddressInput $data): array
    {
        if ($data->addressId) {
            return $this->handleUpdate($customer, $data);
        }

        return $this->handleAdd($customer, $data);
    }

    /**
     * Add a new address for the customer.
     */
    private function handleAdd(Customer $customer, CustomerAddressInput $data): array
    {
        Event::dispatch('customer.addresses.create.before');

        $address = new AddressModel;
        $address->customer_id = $customer->id;
        $address->address_type = 'customer';

        $this->assertRequiredFields($data);
        $this->validateLengths($data);

        $this->mapInputToAddress($address, $data);

        if ($data->defaultAddress) {
            app(CustomerAddressRepository::class)->where('customer_id', $customer->id)
                ->where('address_type', 'customer')
                ->update(['default_address' => false]);
            $address->default_address = true;
        }

        app(CustomerAddressRepository::class)->saveAddress($address);

        Event::dispatch('customer.addresses.create.after', $address);

        return $this->mapAddressToResponse($address);
    }

    /**
     * Reject a missing first name, last name, address or city, whose columns are NOT NULL,
     * so the request fails validation instead of raising a database error.
     */
    private function assertRequiredFields(CustomerAddressInput $data): void
    {
        $required = [
            'firstName' => $data->firstName,
            'lastName' => $data->lastName,
            'address1' => $data->address1,
            'city' => $data->city,
        ];

        foreach ($required as $field => $value) {
            if (blank($value)) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.address.field-required', ['field' => $field]));
            }
        }
    }

    /**
     * Bound the values written to the address columns, including the joined street lines.
     */
    private function validateLengths(CustomerAddressInput $data): void
    {
        $values = get_object_vars($data);
        $values['address'] = array_filter([$data->address1, $data->address2]);

        $rules = array_fill_keys([
            'companyName', 'firstName', 'lastName', 'email', 'city', 'state', 'postcode', 'phone', 'vatId',
        ], ['nullable', 'max:255']);

        if (class_exists(AddressLines::class)) {
            $rules['address'] = [new AddressLines];
        } else {
            $rules['address.*'] = ['nullable', 'max:255'];
        }

        $validator = Validator::make($values, $rules);

        if ($validator->fails()) {
            throw new InvalidInputException($validator->errors()->first(), 422);
        }
    }

    /**
     * Update one of the customer's own addresses.
     */
    private function handleUpdate(Customer $customer, CustomerAddressInput $data): array
    {
        if (! $data->addressId) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.address.address-id-required'));
        }

        $address = app(CustomerAddressRepository::class)->findOneWhere([
            'id' => $data->addressId,
            'customer_id' => $customer->id,
            'address_type' => 'customer',
        ]);

        if (! $address) {
            throw OwnedResourceRefusal::make(
                app(CustomerAddressRepository::class)->getModel()->newQuery()->where('address_type', 'customer'),
                $data->addressId,
                __('bagistoapi::app.graphql.address.address-not-found'),
                $customer->id,
            );
        }

        $this->validateLengths($data);

        Event::dispatch('customer.addresses.update.before', $data->addressId);

        $this->mapInputToAddress($address, $data, true);

        if ($data->defaultAddress) {
            app(CustomerAddressRepository::class)->where('customer_id', $customer->id)
                ->where('address_type', 'customer')
                ->where('id', '!=', $address->id)
                ->update(['default_address' => false]);
            $address->default_address = true;
        }

        app(CustomerAddressRepository::class)->saveAddress($address);

        Event::dispatch('customer.addresses.update.after', $address);

        return $this->mapAddressToResponse($address);
    }

    /**
     * Delete one of the customer's own addresses and return it.
     */
    private function handleDelete(Customer $customer, mixed $data): CustomerAddressInput
    {
        $addressId = $data->addressId ?? $data->id ?? null;

        if (! $addressId) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.address.address-id-required'));
        }

        $address = app(CustomerAddressRepository::class)->findOneWhere([
            'id' => $addressId,
            'customer_id' => $customer->id,
            'address_type' => 'customer',
        ]);

        if (! $address) {
            throw OwnedResourceRefusal::make(
                app(CustomerAddressRepository::class)->getModel()->newQuery()->where('address_type', 'customer'),
                $addressId,
                __('bagistoapi::app.graphql.address.address-not-found'),
                $customer->id,
            );
        }

        $response = $this->mapAddressToInput($address);

        Event::dispatch('customer.addresses.delete.before', $addressId);
        app(CustomerAddressRepository::class)->deleteAddress($address);
        Event::dispatch('customer.addresses.delete.after', $addressId);

        return $response;
    }

    /**
     * Copy the input fields onto the address model.
     */
    private function mapInputToAddress(AddressModel $address, CustomerAddressInput $data, bool $isUpdate = false): void
    {
        if ($isUpdate) {
            if ($data->firstName !== null) {
                $address->first_name = $data->firstName;
            }
            if ($data->lastName !== null) {
                $address->last_name = $data->lastName;
            }
            if ($data->companyName !== null) {
                $address->company_name = $data->companyName;
            }
            if ($data->vatId !== null) {
                $address->vat_id = $data->vatId;
            }
            if ($data->email !== null) {
                $address->email = $data->email;
            }
            if ($data->phone !== null) {
                $address->phone = $data->phone;
            }
            if (
                $data->address1 !== null
                || $data->address2 !== null
            ) {
                $addressData = array_filter([$data->address1 ?? '', $data->address2 ?? '']);
                $address->address = implode(PHP_EOL, $addressData);
            }
            if ($data->country !== null) {
                $address->country = $data->country;
            }
            if ($data->state !== null) {
                $address->state = $data->state;
            }
            if ($data->city !== null) {
                $address->city = $data->city;
            }
            if ($data->postcode !== null) {
                $address->postcode = $data->postcode;
            }
            if ($data->defaultAddress !== null) {
                $address->default_address = $data->defaultAddress;
            }
        } else {
            $address->first_name = $data->firstName ?? null;
            $address->last_name = $data->lastName ?? null;
            $address->company_name = $data->companyName ?? null;
            $address->vat_id = $data->vatId ?? null;
            $address->email = $data->email ?? null;
            $address->phone = $data->phone ?? null;
            $addressData = array_filter([$data->address1 ?? '', $data->address2 ?? '']);
            $address->address = implode(PHP_EOL, $addressData);
            $address->country = $data->country ?? null;
            $address->state = $data->state ?? null;
            $address->city = $data->city ?? null;
            $address->postcode = $data->postcode ?? null;
            $address->default_address = $data->defaultAddress ?? false;
        }
    }

    /**
     * Map an address model to the response array.
     */
    private function mapAddressToResponse(AddressModel $address): array
    {
        $addressLines = array_filter(explode("\n", $address->address ?? ''));

        return [
            'id' => $address->id,
            'addressId' => $address->id,
            'firstName' => $address->first_name,
            'lastName' => $address->last_name,
            'companyName' => $address->company_name,
            'vatId' => $address->vat_id,
            'email' => $address->email,
            'phone' => $address->phone,
            'address1' => $addressLines[0] ?? null,
            'address2' => $addressLines[1] ?? null,
            'country' => $address->country,
            'state' => $address->state,
            'city' => $address->city,
            'postcode' => $address->postcode,
            'defaultAddress' => (bool) $address->default_address,
        ];
    }

    /**
     * Map an address model to a CustomerAddressInput DTO for delete response.
     */
    private function mapAddressToInput(AddressModel $address): CustomerAddressInput
    {
        $addressLines = array_filter(explode("\n", $address->address ?? ''));

        $input = new CustomerAddressInput;
        $input->id = $address->id;
        $input->addressId = $address->id;
        $input->firstName = $address->first_name;
        $input->lastName = $address->last_name;
        $input->companyName = $address->company_name;
        $input->vatId = $address->vat_id;
        $input->email = $address->email;
        $input->phone = $address->phone;
        $input->address1 = $addressLines[0] ?? null;
        $input->address2 = $addressLines[1] ?? null;
        $input->country = $address->country;
        $input->state = $address->state;
        $input->city = $address->city;
        $input->postcode = $address->postcode;
        $input->defaultAddress = (bool) $address->default_address;

        return $input;
    }

    /**
     * Resolve the customer behind a customer access token.
     */
    private function getCustomerFromToken(string $token): ?Customer
    {
        return CurrentCustomer::fromToken($token);
    }
}
