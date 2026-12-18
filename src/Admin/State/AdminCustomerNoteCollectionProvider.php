<?php

namespace Webkul\BagistoApi\Admin\State;

use ApiPlatform\Laravel\Eloquent\Paginator;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Webkul\BagistoApi\Admin\Models\AdminCustomerNote;
use Webkul\BagistoApi\Admin\Security\AdminReadPermissions;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\Customer\Models\Customer;

class AdminCustomerNoteCollectionProvider implements ProviderInterface
{
    /**
     * Provide.
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Paginator
    {
        AdminReadPermissions::authorize($operation, AdminCustomerNote::class);

        $customerId = (int) (
            $uriVariables['customer_id']
            ?? $context['args']['customerId']
            ?? request()->route('customer_id')
            ?? 0
        );

        if (
            $customerId <= 0
            || ! Customer::whereKey($customerId)->exists()
        ) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.customer.not-found'));
        }

        $rows = DB::table('customer_notes')
            ->where('customer_id', $customerId)
            ->orderByDesc('id')
            ->get()
            ->map(fn ($row) => $this->toDto($row))
            ->all();

        $total = count($rows);

        return new Paginator(new LengthAwarePaginator($rows, $total, max($total, 1), 1));
    }

    /**
     * To dto.
     */
    protected function toDto($row): AdminCustomerNote
    {
        $dto = new AdminCustomerNote;
        $dto->id = (int) $row->id;
        $dto->note = $row->note;
        $dto->customerId = (int) $row->customer_id;
        $dto->customerNotified = (bool) $row->customer_notified;
        $dto->createdAt = $row->created_at;

        return $dto;
    }
}
