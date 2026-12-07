<?php

namespace Webkul\BagistoApi\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CustomerWebSessionRepository
{
    /**
     * Whether the store keeps web sessions where they can be read for a customer.
     */
    public function isAvailable(): bool
    {
        return config('session.driver') === 'database'
            && config('auth.defaults.guard') === 'customer';
    }

    /**
     * The live web sessions of a customer, most recently used first.
     */
    public function activeForCustomer(int $customerId): Collection
    {
        if (! $this->isAvailable()) {
            return collect();
        }

        return DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'))
            ->where('user_id', $customerId)
            ->where('last_activity', '>=', now()->subMinutes((int) config('session.lifetime'))->getTimestamp())
            ->orderByDesc('last_activity')
            ->get(['id', 'ip_address', 'user_agent', 'last_activity']);
    }
}
