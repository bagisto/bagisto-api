<?php

namespace Webkul\BagistoApi\Admin\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Carbon;
use Webkul\BagistoApi\Admin\Helper\AdminAuthHelper;
use Webkul\BagistoApi\Admin\Models\AdminCustomerGdprDownloadData;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\Customer\Models\Customer;
use Webkul\Customer\Models\CustomerNote;
use Webkul\Customer\Models\Wishlist;
use Webkul\Product\Models\ProductReview;
use Webkul\Sales\Models\Order;

class AdminCustomerGdprDownloadDataProcessor implements ProcessorInterface
{
    /**
     * Process.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        $admin = AdminAuthHelper::resolveAdmin();
        if (! $admin) {
            throw new AuthenticationException(__('bagistoapi::app.admin.profile.unauthenticated'));
        }
        $this->assertPermission($admin);

        $customerId = (int) ($uriVariables['customer_id']
            ?? request()->route('customer_id')
            ?? ($context['args']['input']['customerId'] ?? null)
            ?? ($context['args']['input']['customer_id'] ?? null)
            ?? 0);

        if ($customerId <= 0) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.customer.not-found'));
        }

        $customer = Customer::with(['addresses', 'group'])->find($customerId);
        if (! $customer) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.customer.not-found'));
        }

        $orders = $this->collectOrders($customer);
        $addresses = $customer->addresses->map(fn ($address) => $address->toArray())->all();
        $reviews = $this->safeQuery(fn () => ProductReview::where('customer_id', $customerId)->get()->map->toArray()->all());
        $wishlist = $this->safeQuery(fn () => Wishlist::where('customer_id', $customerId)->get()->map->toArray()->all());
        $notes = $this->safeQuery(fn () => CustomerNote::where('customer_id', $customerId)->get()->map->toArray()->all());

        $customerData = $customer->toArray();
        unset($customerData['password'], $customerData['remember_token']);

        $dto = new AdminCustomerGdprDownloadData;
        $dto->id = $customerId;
        $dto->customerId = $customerId;
        $dto->customerEmail = $customer->email;
        $dto->generatedAt = Carbon::now()->toIso8601String();
        $dto->data = $this->plainData([
            'customer' => $customerData,
            'addresses' => $addresses,
            'orders' => $orders,
            'reviews' => $reviews,
            'wishlist' => $wishlist,
            'notes' => $notes,
        ]);

        return $dto;
    }

    /**
     * The export as plain arrays and scalars, since core's toArray() leaves collections such as downloadable_links inside.
     */
    protected function plainData(array $data): array
    {
        return json_decode(json_encode($data, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * Collect the customer's orders with their items, addresses and payment.
     *
     * @return array<int,array<string,mixed>>
     */
    protected function collectOrders(Customer $customer): array
    {
        try {
            return Order::with(['items', 'addresses', 'payment'])
                ->where('customer_id', $customer->id)
                ->get()
                ->map(fn ($order) => $order->toArray())
                ->all();
        } catch (\Throwable $exception) {
            return [];
        }
    }

    /**
     * Safe query.
     */
    protected function safeQuery(callable $fn): array
    {
        try {
            $result = $fn();

            return is_array($result) ? $result : [];
        } catch (\Throwable $exception) {
            return [];
        }
    }

    /**
     * Assert permission.
     */
    protected function assertPermission(object $admin): void
    {
        $role = $admin->role ?? null;
        if (! $role) {
            throw new AuthorizationException(__('bagistoapi::app.admin.customer.gdpr.no-permission'));
        }
        if (($role->permission_type ?? null) === 'all') {
            return;
        }
        $perms = $role->permissions ?? [];
        if (is_string($perms)) {
            $perms = array_map('trim', explode(',', $perms));
        }
        if (! is_array($perms)) {
            $perms = [];
        }
        if (
            ! in_array('customers.gdpr_requests', $perms, true)
            && ! in_array('*', $perms, true)
        ) {
            throw new AuthorizationException(__('bagistoapi::app.admin.customer.gdpr.no-permission'));
        }
    }
}
