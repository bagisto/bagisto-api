<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mime\MimeTypes;
use Webkul\Admin\Mail\Admin\RMA\CustomerToAdminConversationNotification;
use Webkul\BagistoApi\Dto\SendCustomerReturnMessageInput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Models\CustomerReturnMessage;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\RMA\Repositories\RMAMessageRepository;
use Webkul\RMA\Repositories\RMARepository;

class CustomerReturnMessageProcessor implements ProcessorInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(
        private readonly ProcessorInterface $persistProcessor,
        private readonly RMARepository $rmaRepository,
        private readonly RMAMessageRepository $rmaMessageRepository,
    ) {}

    /**
     * Process.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if ($data instanceof SendCustomerReturnMessageInput) {
            return $this->handleSend($data->return_id, $data->message, null);
        }

        if ($operation instanceof Post) {
            $returnId = request()->input('return_id', request()->input('returnId'));
            $message = request()->input('message');
            $file = request()->hasFile('file') ? request()->file('file') : null;

            return $this->handleSend($returnId !== null ? (int) $returnId : null, $message, $file);
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }

    /**
     * Handle send.
     */
    private function handleSend(?int $returnId, ?string $message, $file): CustomerReturnMessage
    {
        $customer = CurrentCustomer::user();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.logout.unauthenticated'));
        }

        if (! $returnId) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.return.invalid-input'), 422);
        }

        $rma = $this->rmaRepository
            ->whereHas('order', fn ($query) => $query->where('customer_id', $customer->id))
            ->find($returnId);

        if (! $rma) {
            throw OwnedResourceRefusal::make($this->rmaRepository->getModel()->newQuery(), $returnId, __('bagistoapi::app.graphql.return.not-found'), $customer->id, 'order');
        }

        $allowedTypes = array_filter(array_map(
            'trim',
            explode(',', (string) core()->getConfigData('sales.rma.setting.allowed_file_extension'))
        ));

        if (
            $file
            && ! in_array($file->getMimeType(), $allowedTypes, true)
        ) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.return.invalid-image'), 422);
        }

        $stored = $this->rmaMessageRepository->create([
            'rma_id' => $rma->id,
            'message' => $message,
            'is_admin' => 0,
        ]);

        if ($file) {
            $extension = MimeTypes::getDefault()->getExtensions($file->getMimeType())[0] ?? null;

            $path = $file->storeAs(
                'rmas/'.$rma->id.'/conversations/'.$stored->id,
                Str::random(40).($extension ? '.'.$extension : ''),
                'private'
            );

            $this->rmaMessageRepository->update([
                'attachment_path' => $path,
                'attachment' => $file->getClientOriginalName(),
            ], $stored->id);
        }

        try {
            Mail::queue(new CustomerToAdminConversationNotification($stored->refresh()));
        } catch (\Exception) {
        }

        return CustomerReturnMessage::fromModel($stored->refresh());
    }
}
