<?php

namespace Webkul\BagistoApi\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Webkul\BagistoApi\Repositories\PurchasedDownloadRepository;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\Shop\Traits\ValidatesExternalUrl;

class DownloadablePurchasedController extends Controller
{
    use ValidatesExternalUrl;

    /**
     * Create a new instance.
     */
    public function __construct(
        protected PurchasedDownloadRepository $downloadableLinkPurchasedRepository,
    ) {}

    /**
     * Download a purchased downloadable product file, counting the download only once the file is there.
     */
    public function __invoke(int $id): Response
    {
        $customer = CurrentCustomer::user();

        if (! $customer) {
            return $this->refuse('unauthenticated', 'unauthenticated', 401);
        }

        $downloadableLinkPurchased = $this->downloadableLinkPurchasedRepository->findOneWhere([
            'id' => $id,
            'customer_id' => $customer->id,
        ]);

        if (! $downloadableLinkPurchased) {
            if (OwnedResourceRefusal::ownedByAnother($this->downloadableLinkPurchasedRepository->getModel()->newQuery(), $id, $customer->id)) {
                return response()->json([
                    'message' => __('bagistoapi::app.graphql.auth.resource-forbidden'),
                    'error' => 'forbidden',
                ], 403);
            }

            return $this->refuse('not-found', 'not_found', 404);
        }

        if ($downloadableLinkPurchased->status === 'pending') {
            return $this->refuse('pending', 'download_pending', 403);
        }

        if ($reason = $this->downloadableLinkPurchasedRepository->refusal($downloadableLinkPurchased)) {
            return $this->denyDownload($reason);
        }

        if ($downloadableLinkPurchased->type === 'file') {
            if (! Storage::disk('private')->exists($downloadableLinkPurchased->file)) {
                return $this->refuse('file-not-found', 'file_not_found', 404);
            }

            if (! $this->downloadableLinkPurchasedRepository->spendDownload($id)) {
                return $this->denyDownload();
            }

            return Storage::disk('private')->download($downloadableLinkPurchased->file);
        }

        if (! $this->validateExternalUrl($downloadableLinkPurchased->url)) {
            return $this->refuse('link-not-found', 'not_found', 404);
        }

        $fileName = basename($downloadableLinkPurchased->url);
        $path = tempnam(sys_get_temp_dir(), 'purchase-');

        if (! $path) {
            return $this->refuse('link-not-found', 'not_found', 404);
        }

        try {
            if (! copy($downloadableLinkPurchased->url, $path)) {
                return $this->refuse('link-not-found', 'not_found', 404);
            }

            if (! $this->downloadableLinkPurchasedRepository->spendDownload($id)) {
                return $this->denyDownload();
            }

            $download = response()->download($path, $fileName)->deleteFileAfterSend(true);

            return $download;
        } finally {
            if (! isset($download)) {
                unlink($path);
            }
        }
    }

    /**
     * Preserve both download refusal codes when the allowance is exhausted.
     */
    protected function denyDownload(string $reason = 'download_limit_exceeded'): JsonResponse
    {
        return $this->refuse($reason === 'no_downloads_remaining' ? 'no-downloads-remaining' : 'limit-exceeded', $reason, 403);
    }

    /**
     * The JSON refusal for a download that cannot be served.
     */
    protected function refuse(string $messageKey, string $error, int $status): JsonResponse
    {
        return response()->json([
            'message' => __('bagistoapi::app.graphql.customer-downloadable-product.download.'.$messageKey),
            'error' => $error,
        ], $status);
    }
}
