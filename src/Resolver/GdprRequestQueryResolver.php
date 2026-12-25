<?php

namespace Webkul\BagistoApi\Resolver;

use ApiPlatform\GraphQl\Resolver\QueryItemResolverInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Models\GdprRequest;
use Webkul\BagistoApi\Service\GenericIdNormalizer;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;

class GdprRequestQueryResolver implements QueryItemResolverInterface
{
    /**
     * Handle the invoke magic method.
     */
    public function __invoke(?object $item, array $context): object
    {
        if (! core()->getConfigData('general.gdpr.settings.enabled')) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.gdpr.disabled'));
        }

        $customer = CurrentCustomer::user();

        if (! $customer) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.gdpr.unauthenticated'));
        }

        $id = $context['args']['id'] ?? null;

        if (
            $id === null
            || $id === ''
        ) {
            throw new BadRequestHttpException(__('bagistoapi::app.graphql.gdpr.not-found'));
        }

        $numericId = GenericIdNormalizer::extractNumericId($id);

        if ($numericId === null) {
            throw new BadRequestHttpException(__('bagistoapi::app.graphql.gdpr.not-found'));
        }

        $gdprRequest = GdprRequest::where('id', (int) $numericId)
            ->where('customer_id', $customer->id)
            ->first();

        if (! $gdprRequest) {
            if (OwnedResourceRefusal::ownedByAnother(GdprRequest::query(), $numericId, $customer->id)) {
                throw OwnedResourceRefusal::forbidden();
            }

            throw new BadRequestHttpException(__('bagistoapi::app.graphql.gdpr.not-found'));
        }

        return $gdprRequest;
    }
}
