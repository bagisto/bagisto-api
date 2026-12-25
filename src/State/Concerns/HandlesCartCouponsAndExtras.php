<?php

namespace Webkul\BagistoApi\State\Concerns;

use ApiPlatform\Metadata\Exception\HttpExceptionInterface;
use Webkul\BagistoApi\Dto\CartData;
use Webkul\BagistoApi\Dto\CartInput;
use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\CartRule\Repositories\CartRuleCouponRepository;
use Webkul\Checkout\Facades\Cart as CartFacade;
use Webkul\Checkout\Models\Cart as CartModel;
use Webkul\Checkout\Models\CartAddress;
use Webkul\Customer\Models\Customer;
use Webkul\Shipping\Facades\Shipping;

trait HandlesCartCouponsAndExtras
{
    /**
     * Handle applying coupon code.
     */
    private function handleApplyCoupon(?CartModel $cart, ?Customer $customer, CartInput $data): array
    {
        if (! $cart) {
            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.cart.cart-not-found'));
        }

        if (! $data->couponCode) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.cart.coupon-code-required'), 422);
        }

        if (
            $customer
            && $cart->customer_id !== $customer->id
        ) {
            throw new AuthorizationException(__('bagistoapi::app.graphql.cart.unauthorized-access'));
        }

        CartFacade::setCart($cart);

        $coupon = app(CartRuleCouponRepository::class)->findOneByField('code', $data->couponCode);

        if (! $coupon) {
            throw new InvalidInputException(__('shop::app.checkout.coupon.invalid'), 422);
        }

        if ($cart->coupon_code === $coupon->code) {
            throw new InvalidInputException(__('shop::app.checkout.coupon.already-applied'), 422);
        }

        if ($coupon->cart_rule?->status) {
            try {
                CartFacade::setCouponCode($coupon->code)->collectTotals();
            } catch (HttpExceptionInterface $exception) {
                throw $exception;
            } catch (\Exception $exception) {
                report($exception);

                throw new InvalidInputException(__('shop::app.checkout.coupon.apply-issue'), 422, $exception);
            }
        }

        $cart = CartFacade::getCart();

        if ($cart?->coupon_code !== $coupon->code) {
            throw new InvalidInputException(__('shop::app.checkout.coupon.apply-issue'), 422);
        }

        $cartData = CartData::fromModel($cart);
        $cartData->success = true;
        $cartData->message = __('bagistoapi::app.graphql.cart.coupon-applied');

        return (array) $cartData;
    }

    /**
     * Handle removing coupon code from cart.
     */
    private function handleRemoveCoupon(?CartModel $cart, ?Customer $customer, CartInput $data): array
    {
        if (! $cart) {
            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.cart.cart-not-found'));
        }

        CartFacade::setCart($cart);

        try {
            CartFacade::removeCouponCode()->collectTotals();

            $cart = CartFacade::getCart();

            if (! $cart) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.cart.remove-coupon-failed'), 422);
            }

            $cartData = CartData::fromModel($cart);
            $cartData->success = true;
            $cartData->message = __('bagistoapi::app.graphql.cart.coupon-removed');

            return (array) $cartData;
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            report($exception);

            throw new InvalidInputException(__('bagistoapi::app.graphql.cart.remove-coupon-failed'), 422, $exception);
        }
    }

    /**
     * Handle moving items to wishlist.
     */
    private function handleMoveToWishlist(?CartModel $cart, ?Customer $customer, CartInput $data): array
    {
        $this->assertItemsNotOfAnotherCustomer($customer, (array) $data->itemIds);

        if (! $cart) {
            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.cart.cart-not-found'));
        }

        if (
            ! $data->itemIds
            || ! is_array($data->itemIds)
            || empty($data->itemIds)
        ) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.cart.item-ids-required'), 422);
        }

        CartFacade::setCart($cart);

        foreach ($data->itemIds as $index => $itemId) {
            try {
                $qty = $data->quantities[$index] ?? 1;
                CartFacade::moveToWishlist($itemId, $qty);
            } catch (HttpExceptionInterface $exception) {
                throw $exception;
            } catch (\Exception $exception) {
                report($exception);

                throw new InvalidInputException(__('bagistoapi::app.graphql.cart.move-to-wishlist-failed'), 422, $exception);
            }
        }

        CartFacade::collectTotals();

        $cartId = $cart->id;
        $cart = $this->cartRepository->find($cartId);

        if (! $cart) {
            return $this->emptyCartData($cartId);
        }

        return (array) CartData::fromModel($cart);
    }

    /**
     * Handle estimating shipping methods and tax.
     */
    private function handleEstimateShipping(?CartModel $cart, ?Customer $customer, CartInput $data): array
    {
        if (! $cart) {
            throw new ResourceNotFoundException(__('bagistoapi::app.graphql.cart.cart-not-found'));
        }

        if (
            ! $data->country
            || ! $data->state
            || ! $data->postcode
        ) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.cart.address-data-required'), 422);
        }

        CartFacade::setCart($cart);

        try {
            $address = (new CartAddress)->fill([
                'country' => $data->country,
                'state' => $data->state,
                'postcode' => $data->postcode,
                'cart_id' => $cart->id,
            ]);

            $cart->setRelation('billing_address', $address);
            $cart->setRelation('shipping_address', $address);

            CartFacade::setCart($cart);

            if ($data->shippingMethod) {
                CartFacade::saveShippingMethod($data->shippingMethod);
            }

            CartFacade::collectTotals();

            $estimated = CartFacade::getCart();

            if (! $estimated) {
                return $this->emptyCartData($cart->id);
            }

            $estimated->setRelation('billing_address', $address);
            $estimated->setRelation('shipping_address', $address);

            return (array) CartData::fromModel($estimated);
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            report($exception);

            throw new InvalidInputException(__('bagistoapi::app.graphql.cart.estimate-shipping-failed'), 422, $exception);
        }
    }

    /**
     * Build the response when collecting totals removed the empty cart.
     */
    private function emptyCartData(int $cartId): array
    {
        $cartData = new CartData;
        $cartData->id = $cartId;
        $cartData->itemsCount = 0;
        $cartData->subtotal = 0;
        $cartData->grandTotal = 0;
        $cartData->taxAmount = 0;
        $cartData->discountAmount = 0;
        $cartData->shippingAmount = 0;
        $cartData->items = [];

        return (array) $cartData;
    }
}
