<?php

namespace Webkul\BagistoApi\Http\Controllers;

use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\RMA\Helpers\Attachment;
use Webkul\RMA\Repositories\RMAImageRepository;

class ReturnImageController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected RMAImageRepository $rmaImageRepository,
        protected Attachment $attachment,
    ) {}

    /**
     * Show a photo attached to the customer's own return, as core's shop RMA controller does.
     */
    public function __invoke(int $id): StreamedResponse
    {
        $customer = CurrentCustomer::user();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.logout.unauthenticated'));
        }

        $image = $this->rmaImageRepository
            ->whereHas('rma.order', fn ($query) => $query->where('customer_id', $customer->id))
            ->find($id);

        if (
            ! $image
            && OwnedResourceRefusal::ownedByAnother($this->rmaImageRepository->getModel()->newQuery(), $id, $customer->id, 'rma.order')
        ) {
            throw OwnedResourceRefusal::forbidden();
        }

        if (empty($image?->path)) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.rma.image-not-found'));
        }

        try {
            return $this->attachment->inline($image->path);
        } catch (NotFoundHttpException) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.rma.image-not-found'));
        }
    }
}
