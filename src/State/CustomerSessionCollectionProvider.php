<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Webkul\BagistoApi\Models\CustomerSession;
use Webkul\BagistoApi\Repositories\CustomerApiSessionRepository;
use Webkul\BagistoApi\Repositories\CustomerWebSessionRepository;
use Webkul\BagistoApi\Support\CurrentCustomer;

class CustomerSessionCollectionProvider implements ProviderInterface
{
    /**
     * Create a new customer session provider.
     */
    public function __construct(
        protected CustomerApiSessionRepository $sessionRepository,
        protected CustomerWebSessionRepository $webSessionRepository,
    ) {}

    /**
     * The signed-in customer's live app sessions, then the live web sessions.
     *
     * @return array<int, CustomerSession>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $current = CurrentCustomer::requireSession();

        $apiSessions = $this->sessionRepository
            ->activeForCustomer((int) $current->customer_id)
            ->map(fn ($session) => CustomerSession::fromSession($session, (int) $current->id));

        $webSessions = $this->webSessionRepository
            ->activeForCustomer((int) $current->customer_id)
            ->map(fn ($session) => CustomerSession::fromWebSession($session));

        return $apiSessions->concat($webSessions)->values()->all();
    }
}
