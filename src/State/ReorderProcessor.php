<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Request;
use Webkul\BagistoApi\Dto\ReorderInput;
use Webkul\BagistoApi\Dto\ReorderOutput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\Checkout\Facades\Cart;
use Webkul\Sales\Models\Order;

class ReorderProcessor implements ProcessorInterface
{
    /**
     * Process the reorder operation.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $data = $data instanceof ReorderInput ? $data : new ReorderInput;

        if (isset($uriVariables['id'])) {
            $data->orderId = (int) $uriVariables['id'];
        }

        $this->hydrateInputFromContext($data, $context);

        return $this->handleReorder($data)->toArray();
    }

    /**
     * Add the items of one of the customer's orders to their cart, the way the storefront's reorder does.
     */
    private function handleReorder(ReorderInput $input): ReorderOutput
    {
        $customer = CurrentCustomer::user();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.logout.unauthenticated'));
        }

        if (empty($input->orderId)) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.reorder.order-id-required'), 422);
        }

        $order = $customer->orders()
            ->with('items.product')
            ->find($input->orderId);

        if (! $order) {
            throw OwnedResourceRefusal::make(Order::query(), $input->orderId, __('bagistoapi::app.graphql.reorder.not-found', ['id' => $input->orderId]), $customer->id);
        }

        Cart::initCart($customer);

        if (! Cart::getCart()) {
            Cart::createCart(['customer' => $customer]);
        }

        $itemsAdded = 0;

        foreach ($order->items as $item) {
            try {
                if (
                    ! $item->product
                    || ! $item->product->status
                ) {
                    continue;
                }

                $additional = $item->additional ?? [];

                if (empty($additional['product_id'])) {
                    $additional['product_id'] = $item->product_id;
                }

                if (empty($additional['quantity'])) {
                    $additional['quantity'] = $item->qty_ordered;
                }

                Cart::addProduct($item->product, $additional);

                $itemsAdded++;
            } catch (\Exception $exception) {
            }
        }

        if ($itemsAdded > 0) {
            Cart::collectTotals();
        }

        $output = new ReorderOutput;
        $output->id = $order->id;
        $output->success = $itemsAdded > 0;
        $output->message = $itemsAdded > 0
            ? __('bagistoapi::app.graphql.reorder.reorder-success', ['count' => $itemsAdded])
            : __('bagistoapi::app.graphql.reorder.no-items-added');
        $output->order_id = $order->id;
        $output->items_added_count = $itemsAdded;

        return $output;
    }

    /**
     * Hydrate input from context.
     */
    private function hydrateInputFromContext(ReorderInput $data, array $context): void
    {
        if (! empty($data->orderId)) {
            return;
        }

        $input = $context['args']['input'] ?? $context['args'] ?? null;

        $orderId = $this->extractOrderId($input);

        if ($orderId === null) {
            $request = Request::instance();

            if ($request) {
                $orderId = $this->extractOrderId($request->input('variables.input'))
                    ?? $this->extractOrderId($request->input('input'))
                    ?? $this->extractOrderId($request->input('extensions.variables.input'))
                    ?? $this->extractOrderId($request->all());
            }
        }

        if ($orderId !== null) {
            $data->orderId = $orderId;
        }
    }

    /**
     * Extract order id.
     */
    private function extractOrderId(mixed $input): ?int
    {
        if (is_array($input)) {
            $value = $input['orderId'] ?? $input['order_id'] ?? null;

            return is_numeric($value) ? (int) $value : null;
        }

        if (is_object($input)) {
            $value = $input->orderId ?? $input->order_id ?? null;

            return is_numeric($value) ? (int) $value : null;
        }

        return null;
    }
}
