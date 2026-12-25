<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Models\CustomerReturnMessage;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\RMA\Repositories\RMAMessageRepository;
use Webkul\RMA\Repositories\RMARepository;

class CustomerReturnMessageProvider implements ProviderInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(
        private readonly RMARepository $rmaRepository,
        private readonly RMAMessageRepository $rmaMessageRepository,
    ) {}

    /**
     * Provide.
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): iterable
    {
        $customer = CurrentCustomer::user();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.logout.unauthenticated'));
        }

        $returnId = $context['args']['returnId'] ?? request()->query('return_id');

        if (! $returnId) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.return.invalid-input'), 422);
        }

        $owned = $this->rmaRepository
            ->whereHas('order', fn ($query) => $query->where('customer_id', $customer->id))
            ->find($returnId);

        if (! $owned) {
            throw OwnedResourceRefusal::make($this->rmaRepository->getModel()->newQuery(), $returnId, __('bagistoapi::app.graphql.return.not-found'), $customer->id, 'order');
        }

        return $this->rmaMessageRepository
            ->where('rma_id', (int) $returnId)
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn ($message) => CustomerReturnMessage::fromModel($message))
            ->all();
    }
}
