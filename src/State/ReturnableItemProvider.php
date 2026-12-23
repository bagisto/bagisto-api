<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Illuminate\Support\Facades\Storage;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Models\ReturnableItem;
use Webkul\BagistoApi\State\Concerns\ResolvesReturnableItems;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\RMA\Helpers\Helper as RMAHelper;
use Webkul\RMA\Repositories\RMAItemRepository;
use Webkul\Sales\Repositories\OrderRepository;

class ReturnableItemProvider implements ProviderInterface
{
    use ResolvesReturnableItems;

    /**
     * Create a new instance.
     */
    public function __construct(
        private readonly RMAHelper $rmaHelper,
        private readonly OrderRepository $orderRepository,
        private readonly RMAItemRepository $rmaItemRepository,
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

        $orderId = $uriVariables['order_id']
            ?? $context['args']['orderId']
            ?? request()->query('order_id');

        if (! $orderId) {
            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.return.invalid-order'));
        }

        $order = $this->orderRepository->findOneWhere([
            'id' => (int) $orderId,
            'customer_id' => $customer->id,
        ]);

        if (! $order) {
            throw OwnedResourceRefusal::make($this->orderRepository->getModel()->newQuery(), $orderId, __('bagistoapi::app.graphql.return.invalid-order'), $customer->id);
        }

        return $this->resolveReturnableItems($this->rmaHelper, $this->rmaItemRepository, (int) $order->id)
            ->map(function ($item) {
                $row = new ReturnableItem;
                $row->order_item_id = (int) $item->order_item_id;
                $row->product_id = $item->product_id !== null ? (int) $item->product_id : null;
                $row->sku = $item->sku;
                $row->name = $item->name;
                $row->type = $item->type;
                $row->url_key = $item->url_key;
                $row->price = $item->price !== null ? (float) $item->price : null;
                $row->base_image_url = $item->base_image ? Storage::url($item->base_image) : null;
                $row->qty_ordered = (int) $item->qty_ordered;
                $row->qty_shipped = (int) $item->qty_shipped;
                $row->qty_invoiced = (int) $item->qty_invoiced;
                $row->qty_refunded = (int) $item->qty_refunded;
                $row->qty_canceled = (int) $item->qty_canceled;
                $row->order_status = $item->order_status;
                $row->current_quantity = (int) $item->currentQuantity;
                $row->for_return_quantity = (int) $item->forReturnQuantity;
                $row->for_cancel_quantity = (int) $item->forCancelQuantity;
                $row->rma_quantity = (int) $item->rma_quantity;
                $row->rma_return_period = $item->rma_return_period !== null ? (int) $item->rma_return_period : null;

                return $row;
            })
            ->values()
            ->all();
    }
}
