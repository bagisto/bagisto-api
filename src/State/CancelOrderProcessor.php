<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Request;
use Webkul\BagistoApi\Dto\CancelOrderInput;
use Webkul\BagistoApi\Dto\CancelOrderOutput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Repositories\OrderRepository;

class CancelOrderProcessor implements ProcessorInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(
        private readonly OrderRepository $orderRepository,
    ) {}

    /**
     * Process the cancel order operation.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $data = $data instanceof CancelOrderInput ? $data : new CancelOrderInput;

        if (isset($uriVariables['id'])) {
            $data->orderId = (int) $uriVariables['id'];
        }

        $this->hydrateInputFromContext($data, $context);

        return $this->handleCancel($data)->toArray();
    }

    /**
     * Cancel the order for the authenticated customer.
     */
    private function handleCancel(CancelOrderInput $input): CancelOrderOutput
    {
        $customer = CurrentCustomer::user();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.logout.unauthenticated'));
        }

        if (empty($input->orderId)) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.cancel-order.order-id-required'), 422);
        }

        $order = $customer->orders()->find($input->orderId);

        if (! $order) {
            throw OwnedResourceRefusal::make(Order::query(), $input->orderId, __('bagistoapi::app.graphql.cancel-order.not-found', ['id' => $input->orderId]), $customer->id);
        }

        $result = $this->orderRepository->cancel($order);

        $order->refresh();

        $output = new CancelOrderOutput;
        $output->id = $order->id;
        $output->success = (bool) $result;
        $output->message = $result
            ? __('bagistoapi::app.graphql.cancel-order.cancel-success')
            : __('bagistoapi::app.graphql.cancel-order.cancel-failed');
        $output->order_id = $order->id;
        $output->status = $order->status;

        return $output;
    }

    /**
     * GraphQL input can reach the processor in slightly different shapes depending on
     * whether the client sends variables or an inline literal. Normalize those shapes.
     */
    private function hydrateInputFromContext(CancelOrderInput $data, array $context): void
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
