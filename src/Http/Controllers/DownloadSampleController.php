<?php

namespace Webkul\BagistoApi\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Webkul\Product\Repositories\ProductDownloadableLinkRepository;
use Webkul\Product\Repositories\ProductDownloadableSampleRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Traits\ValidatesExternalUrl;

class DownloadSampleController extends Controller
{
    use ValidatesExternalUrl;

    /**
     * Create a new instance.
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected ProductDownloadableLinkRepository $productDownloadableLinkRepository,
        protected ProductDownloadableSampleRepository $productDownloadableSampleRepository,
    ) {}

    /**
     * Download the sample for a product or one of its links.
     */
    public function __invoke(string $type, int $id): Response
    {
        if ($type === 'link') {
            return $this->downloadLinkSample($id);
        }

        return $this->downloadProductSample($id);
    }

    /**
     * Download link sample.
     */
    private function downloadLinkSample(int $id): Response
    {
        $productDownloadableLink = $this->productDownloadableLinkRepository->find($id);

        if (! $productDownloadableLink) {
            return response()->json([
                'message' => __('bagistoapi::app.graphql.customer-downloadable-product.download.link-not-found'),
                'error' => 'not_found',
            ], 404);
        }

        if ($productDownloadableLink->sample_type === 'file') {
            $privateDisk = Storage::disk('private');

            if ($privateDisk->exists($productDownloadableLink->sample_file)) {
                return $privateDisk->download($productDownloadableLink->sample_file);
            }

            if (Storage::exists($productDownloadableLink->sample_file)) {
                return Storage::download($productDownloadableLink->sample_file);
            }

            return response()->json([
                'message' => __('bagistoapi::app.graphql.customer-downloadable-product.download.file-not-found'),
                'error' => 'file_not_found',
            ], 404);
        }

        return $this->downloadExternalSample($productDownloadableLink->sample_url);
    }

    /**
     * Download product sample.
     */
    private function downloadProductSample(int $id): Response
    {
        $productDownloadableSample = $this->productDownloadableSampleRepository->find($id);

        if (! $productDownloadableSample) {
            return response()->json([
                'message' => __('bagistoapi::app.graphql.product-downloadable-sample.not-found'),
                'error' => 'not_found',
            ], 404);
        }

        $product = $this->productRepository->find($productDownloadableSample->product_id);

        if (
            ! $product
            || ! $product->visible_individually
        ) {
            return response()->json([
                'message' => __('bagistoapi::app.admin.cart.product-not-found'),
                'error' => 'not_found',
            ], 404);
        }

        if ($productDownloadableSample->type === 'file') {
            if (Storage::exists($productDownloadableSample->file)) {
                return Storage::download($productDownloadableSample->file);
            }

            $privateDisk = Storage::disk('private');

            if ($privateDisk->exists($productDownloadableSample->file)) {
                return $privateDisk->download($productDownloadableSample->file);
            }

            return response()->json([
                'message' => __('bagistoapi::app.graphql.customer-downloadable-product.download.file-not-found'),
                'error' => 'file_not_found',
            ], 404);
        }

        return $this->downloadExternalSample($productDownloadableSample->url);
    }

    /**
     * Keep a temporary sample only until its response is sent.
     */
    private function downloadExternalSample(?string $url): Response
    {
        if (
            ! $url
            || ! $this->validateExternalUrl($url)
        ) {
            return $this->missingSample();
        }

        $fileName = basename($url);
        $path = tempnam(sys_get_temp_dir(), 'sample-');

        if (! $path) {
            return $this->missingSample();
        }

        try {
            if (copy($url, $path)) {
                return response()->download($path, $fileName)->deleteFileAfterSend(true);
            }
        } catch (\Throwable $exception) {
            unlink($path);

            throw $exception;
        }

        unlink($path);

        return $this->missingSample();
    }

    /**
     * Return the sample endpoint's missing link response.
     */
    private function missingSample(): Response
    {
        return response()->json([
            'message' => __('bagistoapi::app.graphql.customer-downloadable-product.download.link-not-found'),
            'error' => 'not_found',
        ], 404);
    }
}
