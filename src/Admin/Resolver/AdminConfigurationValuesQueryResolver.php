<?php

namespace Webkul\BagistoApi\Admin\Resolver;

use ApiPlatform\GraphQl\Resolver\QueryItemResolverInterface;
use Webkul\BagistoApi\Admin\Helper\AdminAuthHelper;
use Webkul\BagistoApi\Admin\Models\AdminConfigurationValues;
use Webkul\BagistoApi\Admin\Security\AdminReadPermissions;
use Webkul\BagistoApi\Admin\State\AdminConfigurationSchemaResolver;
use Webkul\BagistoApi\Admin\State\AdminConfigurationValuesProvider;
use Webkul\BagistoApi\Exception\AuthenticationException;

class AdminConfigurationValuesQueryResolver implements QueryItemResolverInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(protected AdminConfigurationSchemaResolver $resolver) {}

    /**
     * Handle the invoke magic method.
     */
    public function __invoke(?object $item, array $context): AdminConfigurationValues
    {
        if (! AdminAuthHelper::resolveAdmin()) {
            throw new AuthenticationException(__('bagistoapi::app.admin.configuration.unauthenticated'));
        }

        AdminReadPermissions::authorize(null, AdminConfigurationValues::class);

        $args = $context['args'] ?? [];
        $payload = AdminConfigurationValuesProvider::buildPayload(
            $this->resolver,
            $args['slug'] ?? null,
            $args['channel'] ?? null,
            $args['locale'] ?? null,
        );

        return AdminConfigurationValuesProvider::toDto($payload);
    }
}
