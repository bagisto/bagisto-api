<?php

namespace Webkul\BagistoApi\Repositories;

use Webkul\Customer\Models\CustomerAddress;
use Webkul\Customer\Repositories\CustomerAddressRepository as BaseCustomerAddressRepository;

class CustomerAddressRepository extends BaseCustomerAddressRepository
{
    /**
     * Store the address mapped from the customer's request.
     */
    public function saveAddress(CustomerAddress $address): void
    {
        $address->save();
    }

    /**
     * Delete the address resolved for its owner.
     */
    public function deleteAddress(CustomerAddress $address): void
    {
        $address->delete();
    }
}
