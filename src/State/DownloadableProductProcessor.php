<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Webkul\BagistoApi\Dto\DownloadableProductDownloadLinkOutput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Repositories\PurchasedDownloadRepository;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\Customer\Models\Customer;

class DownloadableProductProcessor implements ProcessorInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(
        protected PurchasedDownloadRepository $downloadableLinkPurchasedRepository,
    ) {}

    /**
     * Check the customer may download the purchased link and return the URL that downloads it.
     */
    public function process($data, ?Operation $operation = null, array $uriVariables = [], array $context = []): DownloadableProductDownloadLinkOutput
    {
        $customer = $this->getAuthenticatedCustomer();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.downloadable-product.unauthenticated'), 401);
        }

        $downloadableLinkPurchasedId = $this->extractDownloadLinkId($data);

        if (! $downloadableLinkPurchasedId) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.downloadable-product.link-id-required'), 400);
        }

        $downloadableLinkPurchased = $this->downloadableLinkPurchasedRepository->findOneWhere([
            'id' => $downloadableLinkPurchasedId,
            'customer_id' => $customer->id,
        ]);

        if (! $downloadableLinkPurchased) {
            if ($this->downloadableLinkPurchasedRepository->getModel()->newQuery()->whereKey($downloadableLinkPurchasedId)->exists()) {
                throw new AuthorizationException(__('bagistoapi::app.graphql.downloadable-product.not-owner'), 403);
            }

            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.downloadable-product.link-not-found'), 404);
        }

        $this->validateCustomerOwnership($downloadableLinkPurchased, $customer);
        $this->validateDownloadStatus($downloadableLinkPurchased);
        $this->validateDownloadLimits($downloadableLinkPurchased);

        $output = new DownloadableProductDownloadLinkOutput;
        $output->id = (int) $downloadableLinkPurchased->id;
        $output->url = route('bagistoapi.customer_downloadable_product_download', ['id' => $downloadableLinkPurchased->id]);

        return $output;
    }

    /**
     * Extract downloadable link ID from input data.
     */
    private function extractDownloadLinkId($data): ?int
    {
        if (
            is_object($data)
            && property_exists($data, 'downloadableLinkPurchasedId')
        ) {
            return $data->downloadableLinkPurchasedId;
        }

        if (is_array($data)) {
            return $data['downloadableLinkPurchasedId']
                ?? $data['input']['downloadableLinkPurchasedId']
                ?? null;
        }

        return null;
    }

    /**
     * Validate that the download link belongs to the authenticated customer.
     */
    private function validateCustomerOwnership(object $downloadableLinkPurchased, Customer $customer): void
    {
        if ((int) $downloadableLinkPurchased->order?->customer_id !== (int) $customer->id) {
            throw new AuthorizationException(__('bagistoapi::app.graphql.downloadable-product.not-owner'), 403);
        }
    }

    /**
     * Validate that the download is in an allowed state.
     */
    private function validateDownloadStatus(object $downloadableLinkPurchased): void
    {
        if ($downloadableLinkPurchased->status == 'pending') {
            throw new InvalidInputException(__('bagistoapi::app.graphql.downloadable-product.pending'), 403);
        }
    }

    /**
     * Validate that download limits have not been exceeded.
     */
    private function validateDownloadLimits(object $downloadableLinkPurchased): void
    {
        $reason = $this->downloadableLinkPurchasedRepository->refusal($downloadableLinkPurchased);

        if ($reason === 'download_limit_exceeded') {
            throw new InvalidInputException(__('bagistoapi::app.graphql.downloadable-product.limit-exceeded'), 403);
        }

        if ($reason === 'no_downloads_remaining') {
            throw new InvalidInputException(__('bagistoapi::app.graphql.downloadable-product.no-downloads-left'), 403);
        }
    }

    /**
     * Retrieve the customer behind the customer access token.
     */
    private function getAuthenticatedCustomer(): ?Customer
    {
        $customer = CurrentCustomer::user();

        return $customer instanceof Customer ? $customer : null;
    }
}
