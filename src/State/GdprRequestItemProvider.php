<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Models\GdprRequest;
use Webkul\BagistoApi\State\Concerns\GdprFeatureGate;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;

class GdprRequestItemProvider implements ProviderInterface
{
    use GdprFeatureGate;

    /**
     * Provide.
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        $this->assertGdprEnabled();

        $customer = CurrentCustomer::user();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.gdpr.unauthenticated'));
        }

        $id = $uriVariables['id'] ?? null;

        if (
            is_string($id)
            && str_contains($id, '/')
        ) {
            $id = basename($id);
        }

        if (! is_numeric($id)) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.gdpr.not-found'), 404);
        }

        $gdprRequest = GdprRequest::where('id', (int) $id)
            ->where('customer_id', $customer->id)
            ->first();

        if (! $gdprRequest) {
            if (OwnedResourceRefusal::ownedByAnother(GdprRequest::query(), $id, $customer->id)) {
                throw OwnedResourceRefusal::forbidden();
            }

            throw new InvalidInputException(__('bagistoapi::app.graphql.gdpr.not-found'), 404);
        }

        return $gdprRequest;
    }
}
