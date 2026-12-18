<?php

namespace Webkul\BagistoApi\Admin\State;

use ApiPlatform\Laravel\Eloquent\Paginator;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Webkul\BagistoApi\Admin\Models\AdminMarketingCartRuleCoupon;
use Webkul\BagistoApi\Admin\Security\AdminReadPermissions;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\CartRule\Models\CartRule;
use Webkul\CartRule\Models\CartRuleCoupon;

class AdminMarketingCartRuleCouponCollectionProvider implements ProviderInterface
{
    /**
     * Provide.
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Paginator
    {
        AdminReadPermissions::authorize($operation, AdminMarketingCartRuleCoupon::class);

        $cartRuleId = (int) (
            $uriVariables['cart_rule_id']
            ?? $context['args']['cartRuleId']
            ?? $context['args']['cart_rule_id']
            ?? request()->route('cart_rule_id')
            ?? 0
        );

        if (
            $cartRuleId <= 0
            && ! empty($context['args'])
            && is_array($context['args'])
        ) {
            foreach ($context['args'] as $arg) {
                if (
                    is_array($arg)
                    && ! empty($arg['cartRuleId'])
                ) {
                    $cartRuleId = (int) $arg['cartRuleId'];
                    break;
                }
            }
        }

        if (
            $cartRuleId <= 0
            || ! CartRule::find($cartRuleId)
        ) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.marketing.cart-rule-coupon.cart-rule-not-found'));
        }

        $rows = CartRuleCoupon::where('cart_rule_id', $cartRuleId)
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn ($coupon) => AdminMarketingCartRuleCouponProcessor::toDto($coupon))
            ->all();

        $total = count($rows);
        $perPage = max($total, 1);

        return new Paginator(new LengthAwarePaginator($rows, $total, $perPage, 1));
    }
}
