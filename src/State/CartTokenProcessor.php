<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Request;
use Webkul\BagistoApi\Dto\CartData;
use Webkul\BagistoApi\Dto\CartInput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Facades\CartTokenFacade;
use Webkul\BagistoApi\Facades\TokenHeaderFacade;
use Webkul\BagistoApi\Repositories\GuestCartTokensRepository;
use Webkul\BagistoApi\Services\Cart\GuestCartMerger;
use Webkul\BagistoApi\State\Concerns\HandlesBookingCartItems;
use Webkul\BagistoApi\State\Concerns\HandlesCartCouponsAndExtras;
use Webkul\BagistoApi\State\Concerns\HandlesCartItems;
use Webkul\BagistoApi\State\Concerns\HandlesCartLifecycle;
use Webkul\BagistoApi\Support\CartOptionFileStaging;
use Webkul\Checkout\Models\Cart as CartModel;
use Webkul\Checkout\Repositories\CartRepository;
use Webkul\Customer\Models\Customer;

class CartTokenProcessor implements ProcessorInterface
{
    use HandlesBookingCartItems;
    use HandlesCartCouponsAndExtras;
    use HandlesCartItems;
    use HandlesCartLifecycle;

    /**
     * The cart action each REST operation runs, keyed by operation name; a GraphQL mutation is named after its action.
     */
    private const REST_ACTIONS = [
        'shop_cart_create' => 'create',
        'shop_cart_add_item' => 'addItem',
        'shop_cart_update_item' => 'updateItem',
        'shop_cart_remove_item' => 'removeItem',
        'shop_cart_remove_items' => 'removeItems',
        'shop_cart_move_items_to_wishlist' => 'moveItemsToWishlist',
        'shop_cart_apply_coupon' => 'applyCoupon',
        'shop_cart_remove_coupon' => 'removeCoupon',
        'shop_cart_merge' => 'merge',
        'shop_cart_estimate_shipping' => 'estimateShipping',
    ];

    /**
     * Create a new instance.
     */
    public function __construct(
        protected CartRepository $cartRepository,
        protected GuestCartTokensRepository $guestCartTokensRepository,
        protected GuestCartMerger $guestCartMerger,
        protected CartOptionFileStaging $optionFileStaging
    ) {}

    /**
     * Run the cart action the operation names on the cart of the bearer token.
     */
    public function process(
        mixed $data,
        Operation $operation,
        array $uriVariables = [],
        array $context = []
    ): mixed {
        $action = self::REST_ACTIONS[$operation->getName()] ?? $operation->getName();

        $data = $this->normalizeInputData($data, $context, $uriVariables);

        $token = $this->bearerToken($context);

        if (
            $action !== 'create'
            && ! $token
        ) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.cart.authentication-required'));
        }

        $customer = $token ? $this->getCustomerFromToken($token) : null;

        $cart = $this->resolveCart($action, $data, $customer, $token);

        if (
            ! $cart
            && ! $customer
            && ! in_array($action, ['create', 'merge'], true)
        ) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.cart.invalid-token'));
        }

        $guestToken = ! $customer
            && $cart
            && $action !== 'merge'
            ? $token
            : null;

        try {
            $result = $this->executeOperation($action, $cart, $customer, $data);
        } finally {
            $this->keepGuestTokenBound($guestToken);
        }

        if (
            $operation instanceof HttpOperation
            && is_array($result)
            && isset($result['items'])
            && is_array($result['items'])
        ) {
            $result['items'] = array_map(
                static fn ($item) => is_object($item) ? (array) $item : $item,
                $result['items']
            );
        }

        if (
            $customer
            && in_array($action, ['create', 'addItem'], true)
            && ! $data->isBuyNow
        ) {
            CartTokenFacade::forgetBuyNowCart($customer);
        }

        return $result;
    }

    /**
     * Read the cart of the bearer token with its totals recollected.
     */
    public function readCart(array $context = []): CartData
    {
        $token = $this->bearerToken($context);

        if (! $token) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.cart.authentication-required'));
        }

        $customer = $this->getCustomerFromToken($token);

        $cart = $this->resolveCart('read', new CartInput, $customer, $token);

        if (
            ! $cart
            && ! $customer
        ) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.cart.invalid-token'));
        }

        $guestToken = ! $customer
            && $cart
            ? $token
            : null;

        try {
            return $this->handleGetCart($cart, $customer);
        } finally {
            $this->keepGuestTokenBound($guestToken);
        }
    }

    /**
     * The bearer token of the request, a customer token or a guest cart token.
     */
    private function bearerToken(array $context): ?string
    {
        $request = Request::instance() ?? ($context['request'] ?? null);

        return $request ? TokenHeaderFacade::getAuthorizationBearerToken($request) : null;
    }

    /**
     * Give a guest token a new empty cart when core deleted its cart for being empty, so the token keeps working.
     */
    private function keepGuestTokenBound(?string $guestToken): void
    {
        if (
            ! $guestToken
            || $this->guestCartTokensRepository->findCartByToken($guestToken)
        ) {
            return;
        }

        $cart = CartTokenFacade::createCart();

        $this->guestCartTokensRepository->updateOrCreate(
            ['token' => $guestToken],
            ['cart_id' => $cart->id],
        );
    }

    /**
     * Build the action input from the GraphQL input, the REST body and the cart item id in the path.
     */
    private function normalizeInputData(mixed $data, array $context, array $uriVariables): CartInput
    {
        $data = $data instanceof CartInput ? $data : new CartInput;

        $this->applyGraphQlInput($data, $context);
        $this->applyRestBody($data, $context);

        if (isset($uriVariables['id'])) {
            $data->cartItemId = (int) $uriVariables['id'];
        }

        return $data;
    }

    /**
     * Copy the GraphQL mutation `input` onto the matching DTO properties.
     */
    private function applyGraphQlInput(CartInput $data, array $context): void
    {
        $inputData = $context['args']['input'] ?? null;

        if (! is_array($inputData)) {
            return;
        }

        foreach ($inputData as $key => $value) {
            if (property_exists($data, $key)) {
                $data->$key = $value;
            }
        }
    }

    /**
     * Fill DTO properties the serializer left empty, because it snake-cases camelCase JSON keys.
     */
    private function applyRestBody(CartInput $data, array $context): void
    {
        $request = $context['request'] ?? null;

        if (
            ! $request
            || ! in_array($request->getMethod(), ['POST', 'PUT'], true)
        ) {
            return;
        }

        foreach ($request->json()->all() as $key => $value) {
            $camelKey = lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $key))));

            if (
                ! property_exists($data, $camelKey)
                || $data->$camelKey !== null
            ) {
                continue;
            }

            $data->$camelKey = $this->castForProperty($data, $camelKey, $value);
        }
    }

    /**
     * Encode arrays as JSON for string-typed DTO properties such as booking and bundleOptions.
     */
    private function castForProperty(object $data, string $property, mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        $type = (new \ReflectionProperty($data, $property))->getType();

        return $type instanceof \ReflectionNamedType
            && $type->getName() === 'string'
            ? json_encode($value)
            : $value;
    }

    /**
     * Resolve the cart the action works on: the bearer's, or for a merge the guest cart being merged.
     */
    private function resolveCart(string $action, CartInput $data, ?Customer $customer, ?string $token): ?CartModel
    {
        if ($action === 'merge') {
            return $this->resolveGuestCartForMerge($data);
        }

        if (
            $customer
            && in_array($action, ['create', 'addItem'], true)
        ) {
            return $this->cartRepository->findOneWhere([
                'customer_id' => $customer->id,
                'is_active' => 1,
            ]);
        }

        if ($token) {
            return CartTokenFacade::getCartByToken($token);
        }

        return null;
    }

    /**
     * Resolve the guest cart to merge only from its guest cart token, never from a bare id.
     */
    private function resolveGuestCartForMerge(CartInput $data): ?CartModel
    {
        return $this->guestCartMerger->findMergeable($data->guestCartToken, $data->cartId ? (int) $data->cartId : null);
    }

    /**
     * Run the handler of the action.
     */
    private function executeOperation(
        string $action,
        ?CartModel $cart,
        ?Customer $customer,
        CartInput $data
    ): mixed {
        return match ($action) {
            'create' => $this->handleCreateOrGetCart($customer, $data),
            'addItem' => $this->handleAddProduct($cart, $customer, $data),
            'updateItem' => $this->handleUpdateItem($cart, $customer, $data),
            'removeItem' => $this->handleRemoveItem($cart, $customer, $data),
            'removeItems' => $this->handleRemoveItems($cart, $customer, $data),
            'moveItemsToWishlist' => $this->handleMoveToWishlist($cart, $customer, $data),
            'applyCoupon' => $this->handleApplyCoupon($cart, $customer, $data),
            'removeCoupon' => $this->handleRemoveCoupon($cart, $customer, $data),
            'merge' => $this->handleMergeGuest($cart, $customer, $data),
            'estimateShipping' => $this->handleEstimateShipping($cart, $customer, $data),
            default => throw new InvalidInputException(__('bagistoapi::app.graphql.cart.unknown-operation')),
        };
    }
}
