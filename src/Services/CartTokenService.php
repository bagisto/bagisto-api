<?php

namespace Webkul\BagistoApi\Services;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\BagistoApi\Repositories\CustomerApiSessionRepository;
use Webkul\BagistoApi\Repositories\GuestCartTokensRepository;
use Webkul\BagistoApi\Support\CurrentCustomer;
use Webkul\BagistoApi\Support\OwnedResourceRefusal;
use Webkul\Checkout\Contracts\Cart;
use Webkul\Checkout\Facades\Cart as CartFacade;
use Webkul\Checkout\Repositories\CartRepository;
use Webkul\Customer\Models\Customer;
use Webkul\Product\Contracts\Product;
use Webkul\Sales\Repositories\OrderRepository;

class CartTokenService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected CartRepository $cartRepository,
        protected GuestCartTokensRepository $guestCartTokensRepository
    ) {}

    /**
     * Get cart by token (guest or customer).
     */
    public function getCartByToken(string $token): ?object
    {
        try {
            $cart = $this->guestCartTokensRepository->findCartByToken($token);

            if ($cart?->is_buy_now) {
                if (
                    $cart->customer_id
                    || $this->hasOrder($cart)
                ) {
                    return null;
                }

                $this->restoreGuestBasket($cart);

                return $cart;
            }

            if ($cart?->is_active) {
                return $cart;
            }

            $customer = $this->getCustomerByToken($token);

            if ($customer) {
                $this->actAsCustomer($customer);

                $session = $token === request()->bearerToken() ? CurrentCustomer::session() : null;

                if ($cartId = $session?->buy_now_cart_id) {
                    $cart = $this->cartRepository->findOneWhere([
                        'id' => $cartId,
                        'customer_id' => $customer->id,
                        'is_buy_now' => 1,
                    ]);

                    if (
                        $cart
                        && ! $this->hasOrder($cart)
                    ) {
                        return $cart;
                    }

                    $this->forgetBuyNowCart($customer);
                }

                return $this->cartRepository->findOneWhere([
                    'customer_id' => $customer->id,
                    'is_active' => 1,
                ]);
            }

            return null;
        } catch (\Exception $exception) {
            return null;
        }
    }

    /**
     * The refusal for a token that reached no cart: 404 for a signed-in customer, 401 for any other bearer.
     */
    public function unresolvedCartException(string $token, string $notFoundMessage): AuthenticationException|ResourceNotFoundException
    {
        return $this->getCustomerByToken($token)
            ? new ResourceNotFoundException($notFoundMessage)
            : new AuthenticationException($notFoundMessage);
    }

    /**
     * The refusal for a cart or order the bearer does not hold: 401 for an unknown token, 403 for a customer
     * asking for another customer's, else 404, so that a guest token cannot tell which records exist.
     */
    public function unownedRecordException(
        string $token,
        Builder $query,
        mixed $id,
        string $notFoundMessage
    ): AuthenticationException|AuthorizationException|ResourceNotFoundException {
        if ($customer = $this->getCustomerByToken($token)) {
            return OwnedResourceRefusal::make($query, $id, $notFoundMessage, $customer->id);
        }

        return $this->guestCartTokensRepository->findByToken($token)
            ? new ResourceNotFoundException($notFoundMessage)
            : new AuthenticationException($notFoundMessage);
    }

    /**
     * Let core create the checkout for the bearer without inheriting a storefront session.
     */
    public function createBuyNowCart(Product $product, array $data, Cart $basket): Cart
    {
        $guard = Auth::getDefaultDriver();

        Auth::shouldUse($basket->customer_id ? 'customer' : CurrentCustomer::GUARD);

        try {
            $cart = CartFacade::createBuyNowCart($product, $data);
        } finally {
            Auth::shouldUse($guard);
        }

        if ($basket->customer_id) {
            app(CustomerApiSessionRepository::class)->selectBuyNowCart(CurrentCustomer::requireSession(), $cart->id);
        }

        return $cart;
    }

    /**
     * Return to the active basket when the customer starts a regular cart.
     */
    public function forgetBuyNowCart(Customer $customer): void
    {
        $session = CurrentCustomer::session();

        if (
            $session?->buy_now_cart_id
            && $session->customer_id === $customer->id
        ) {
            app(CustomerApiSessionRepository::class)->selectBuyNowCart($session, null);
        }
    }

    /**
     * Restore the original guest basket so core can remove the mirrored items when the order is placed.
     */
    public function restoreGuestBasket(Cart $cart): void
    {
        if (
            ! $cart->is_buy_now
            || $cart->customer_id
        ) {
            return;
        }

        $basketId = $this->guestCartTokensRepository->findOneWhere(['cart_id' => $cart->id])?->basket_id;

        session()->forget('cart');

        if ($basketId) {
            $basket = $this->cartRepository->findOneWhere([
                'id' => $basketId,
                'customer_id' => null,
                'is_active' => 1,
                'is_guest' => 1,
            ]);

            if ($basket) {
                CartFacade::setCart($basket);
            }
        }
    }

    /**
     * Resolve an owned cart even after a gateway has placed its order.
     */
    public function getOwnedCart(string $token, int $cartId): ?object
    {
        $guestCart = $this->guestCartTokensRepository->findCartByToken($token);

        if ($guestCart) {
            if ((int) $guestCart->id !== $cartId) {
                return null;
            }

            $this->restoreGuestBasket($guestCart);

            return $guestCart;
        }

        $customer = $this->getCustomerByToken($token);

        if (! $customer) {
            return null;
        }

        $this->actAsCustomer($customer);

        return $this->cartRepository->findOneWhere([
            'id' => $cartId,
            'customer_id' => $customer->id,
        ]);
    }

    /**
     * Make the bearer's customer the current storefront customer for this request, so core
     * resolves their customer group for prices and cart rules instead of the guest group.
     */
    public function actAsCustomer(Customer $customer): void
    {
        Auth::guard('customer')->setUser($customer);
    }

    /**
     * Create an active cart with the same defaults core's Cart::createCart() writes. The
     * customer is passed explicitly, as an API guest must never inherit a session user.
     */
    public function createCart(?Customer $customer = null): Cart
    {
        $data = [
            'is_guest' => 1,
            'is_active' => 1,
            'channel_id' => core()->getCurrentChannel()->id,
            'global_currency_code' => $baseCurrencyCode = core()->getBaseCurrencyCode(),
            'base_currency_code' => $baseCurrencyCode,
            'channel_currency_code' => core()->getChannelBaseCurrencyCode(),
            'cart_currency_code' => core()->getCurrentCurrencyCode(),
        ];

        if ($customer) {
            $data = array_merge($data, [
                'is_guest' => 0,
                'customer_id' => $customer->id,
                'customer_first_name' => $customer->first_name,
                'customer_last_name' => $customer->last_name,
                'customer_email' => $customer->email,
            ]);
        }

        return $this->cartRepository->create($data);
    }

    /**
     * Get cart by direct ID lookup.
     */
    public function getCartById(int $cartId): ?object
    {
        return $this->cartRepository->find($cartId);
    }

    /**
     * Resolve the current bearer once and authenticate separately supplied customer tokens independently.
     */
    public function getCustomerByToken(string $token): ?object
    {
        return request()->bearerToken() === $token
            ? CurrentCustomer::user()
            : CurrentCustomer::fromToken($token);
    }

    /**
     * Get guest token record details.
     */
    public function getGuestTokenRecord(string $token): ?object
    {
        return $this->guestCartTokensRepository->findByToken($token);
    }

    /**
     * Determine whether a token belongs to a guest, a customer or neither.
     */
    public function getTokenType(string $token): string
    {
        if ($this->guestCartTokensRepository->findByToken($token)) {
            return 'guest';
        }

        if ($this->getCustomerByToken($token)) {
            return 'customer';
        }

        return 'unknown';
    }

    /**
     * Check if token exists and has an associated cart.
     */
    public function isValidToken(string $token): bool
    {
        return $this->getCartByToken($token) !== null;
    }

    /**
     * A buy now cart stays inactive throughout checkout, so its order marks completion.
     */
    protected function hasOrder(Cart $cart): bool
    {
        return (bool) app(OrderRepository::class)->findOneWhere(['cart_id' => $cart->id]);
    }
}
