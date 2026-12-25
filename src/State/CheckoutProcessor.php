<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Exception\HttpExceptionInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Webkul\BagistoApi\Dto\CheckoutAddressInput;
use Webkul\BagistoApi\Dto\CheckoutAddressOutput;
use Webkul\BagistoApi\Dto\CheckoutOrderOutput;
use Webkul\BagistoApi\Dto\CheckoutPaymentMethodOutput;
use Webkul\BagistoApi\Dto\CheckoutShippingMethodOutput;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Facades\CartTokenFacade;
use Webkul\BagistoApi\Facades\TokenHeaderFacade;
use Webkul\BagistoApi\Rules\JoinedAddressLines;
use Webkul\BagistoApi\State\Concerns\ResolvesCartToken;
use Webkul\BagistoApi\State\Concerns\ValidatesCheckoutCart;
use Webkul\CartRule\Exceptions\CouponUsageLimitExceededException;
use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Repositories\CartRepository;
use Webkul\Core\Rules\AddressLines;
use Webkul\Core\Rules\PhoneNumber;
use Webkul\Core\Rules\PostCode;
use Webkul\Customer\Repositories\CustomerRepository;
use Webkul\Customer\Rules\VatIdRule;
use Webkul\Payment\Facades\Payment;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Shipping\Facades\Shipping;

class CheckoutProcessor implements ProcessorInterface
{
    use ResolvesCartToken;
    use ValidatesCheckoutCart;

    /**
     * The checkout step each REST operation runs, keyed by operation name; a GraphQL mutation is named after its step.
     */
    private const REST_ACTIONS = [
        'shop_cart_save_address' => 'saveAddress',
        'shop_cart_set_shipping_method' => 'setShippingMethod',
        'shop_cart_set_payment_method' => 'setPaymentMethod',
        'shop_cart_place_order' => 'placeOrder',
    ];

    /**
     * Create a new instance.
     */
    public function __construct(
        protected CustomerRepository $customerRepository,
        protected OrderRepository $orderRepository,
        protected CartRepository $cartRepository
    ) {}

    /**
     * Process checkout operation.
     */
    public function process(
        mixed $data,
        Operation $operation,
        array $uriVariables = [],
        array $context = []
    ): mixed {
        $request = Request::instance() ?? ($context['request'] ?? null);
        $action = self::REST_ACTIONS[$operation->getName()] ?? $operation->getName();

        if (
            $operation instanceof Post
            && ! $data instanceof CheckoutAddressInput
        ) {
            $data = $this->buildCheckoutAddressInputFromRequest($request);
        }

        if (! $data instanceof CheckoutAddressInput) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.invalid-input'));
        }

        $token = null;
        if ($request) {
            $token = TokenHeaderFacade::getAuthorizationBearerToken($request);
        }

        if (! $token) {
            throw new AuthenticationException(__('bagistoapi::app.graphql.cart.authentication-required'));
        }

        $cart = CartTokenFacade::getCartByToken($token);

        if (! $cart) {
            throw CartTokenFacade::unresolvedCartException($token, __('bagistoapi::app.graphql.cart.invalid-token'));
        }

        return match ($action) {
            'saveAddress' => $this->saveAddress($cart, $data),
            'setShippingMethod' => $this->saveShippingMethod($cart, $data),
            'setPaymentMethod' => $this->savePaymentMethod($cart, $data),
            'placeOrder' => $this->createOrder($cart, $data),
            default => throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.unknown-operation', ['operation' => $action])),
        };
    }

    /**
     * Save billing and shipping addresses for cart, the way core's checkout address step does.
     */
    private function saveAddress($cart, CheckoutAddressInput $input)
    {
        try {
            Cart::setCart($cart);

            $this->assertGuestCheckoutAllowed($cart);

            $this->assertCartHasNoErrors();

            if (
                ! $input->billingFirstName
                && ! $input->billingAddress
            ) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.billing-address-required'), 422);
            }

            $useForShipping = (bool) $input->useForShipping;

            $needsShippingAddress = $cart->haveStockableItems()
                && ! $useForShipping;

            if (
                $needsShippingAddress
                && ! $input->shippingFirstName
                && ! $input->shippingAddress
            ) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.shipping-address-required'), 422);
            }

            $params = [
                'billing' => [
                    ...$this->addressParams('billing', $input),
                    'use_for_shipping' => $useForShipping,
                ],
            ];

            if ($needsShippingAddress) {
                $params['shipping'] = $this->addressParams('shipping', $input);
            }

            $this->validateAddresses($params);

            Cart::saveAddresses($params);

            Cart::collectTotals();

            $cart = Cart::getCart() ?? throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.cart-empty'), 422);

            if ($cart->haveStockableItems()) {
                Shipping::collectRates();
            }

            return $this->buildAddressOutput($cart->billing_address, $cart->shipping_address);
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            report($exception);

            throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.address-save-failed'), 422, $exception);
        }
    }

    /**
     * Map one side of the address input to the keys core's cart address step expects.
     */
    private function addressParams(string $type, CheckoutAddressInput $input): array
    {
        $address = $input->{$type.'Address'};

        $vatId = $type === 'billing' ? ['vat_id' => $input->billingVatId] : [];

        return [
            ...$vatId,
            'company_name' => $input->{$type.'CompanyName'},
            'first_name' => $input->{$type.'FirstName'},
            'last_name' => $input->{$type.'LastName'},
            'email' => $input->{$type.'Email'} ?: $input->billingEmail,
            'address' => filled($address) ? [$address] : [],
            'country' => $input->{$type.'Country'},
            'state' => $input->{$type.'State'},
            'city' => $input->{$type.'City'},
            'postcode' => $input->{$type.'Postcode'},
            'phone' => $input->{$type.'PhoneNumber'},
        ];
    }

    /**
     * Apply the storefront's cart address rules, reporting failures by their API field names.
     */
    private function validateAddresses(array $params): void
    {
        $rules = [];

        $attributes = [];

        foreach (array_keys($params) as $type) {
            $rules += [
                "{$type}.company_name" => ['nullable', 'max:255'],
                "{$type}.first_name" => ['required', 'max:255'],
                "{$type}.last_name" => ['required', 'max:255'],
                "{$type}.email" => ['required', 'max:255'],
                "{$type}.address" => ['required', 'array', 'min:1', class_exists(AddressLines::class) ? new AddressLines : new JoinedAddressLines],
                "{$type}.city" => ['required', 'max:255'],
                "{$type}.country" => core()->isCountryRequired() ? ['required', 'max:255'] : ['nullable', 'max:255'],
                "{$type}.state" => [core()->isStateRequired() ? 'required' : 'nullable', 'max:255'],
                "{$type}.postcode" => core()->isPostCodeRequired() ? ['required', 'max:255', new PostCode] : ['max:255', new PostCode],
                "{$type}.phone" => ['required', 'max:255', new PhoneNumber],
            ];

            $attributes += [
                "{$type}.company_name" => "{$type}CompanyName",
                "{$type}.first_name" => "{$type}FirstName",
                "{$type}.last_name" => "{$type}LastName",
                "{$type}.email" => "{$type}Email",
                "{$type}.address" => "{$type}Address",
                "{$type}.city" => "{$type}City",
                "{$type}.country" => "{$type}Country",
                "{$type}.state" => "{$type}State",
                "{$type}.postcode" => "{$type}Postcode",
                "{$type}.phone" => "{$type}PhoneNumber",
            ];
        }

        if (isset($params['billing'])) {
            $rules['billing.vat_id'] = ['max:255', (new VatIdRule)->setCountry($params['billing']['country'] ?? null)];
            $attributes['billing.vat_id'] = 'billingVatId';
        }

        $validator = Validator::make($params, $rules, [], $attributes);

        if ($validator->fails()) {
            throw new InvalidInputException($validator->errors()->first(), 422);
        }
    }

    /**
     * Save shipping method for cart.
     */
    private function saveShippingMethod($cart, CheckoutAddressInput $input)
    {
        try {
            cart()->setCart($cart);

            $this->assertCartHasNoErrors();

            if (! $input->shippingMethod) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.shipping-method-required'), 422);
            }

            Shipping::collectRates();

            if (! Shipping::isMethodCodeExists($input->shippingMethod)) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.invalid-shipping-method'), 422);
            }

            if (! Cart::saveShippingMethod($input->shippingMethod)) {
                throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.shipping-method-save-failed'), 422);
            }

            Cart::collectTotals();

            return $this->shippingMethodOutput([
                'id' => (string) $cart->id,
                'success' => true,
                'message' => __('bagistoapi::app.graphql.checkout.shipping-method-saved'),
                'cart_token' => $this->resolveCartToken($cart),
                'shipping_method' => (string) ($cart->shipping_method ?? ''),
            ]);
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            report($exception);

            throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.shipping-method-save-failed'), 422, $exception);
        }
    }

    /**
     * Save payment method for cart.
     */
    private function savePaymentMethod($cart, CheckoutAddressInput $input)
    {
        cart()->setCart($cart);

        if (! $input->paymentMethod) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.payment-method-required'), 422);
        }

        $this->assertCartHasNoErrors();

        $paymentMethodConfig = config('payment_methods.'.$input->paymentMethod);
        if (
            ! $paymentMethodConfig
            || ! isset($paymentMethodConfig['class'])
            || ! $this->isPaymentMethodAvailable($input->paymentMethod)
        ) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.invalid-payment-method'), 422);
        }

        if (! Cart::savePaymentMethod(['method' => $input->paymentMethod])) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.payment-method-save-failed'), 422);
        }

        try {
            Cart::collectTotals();
            $cart = Cart::getCart() ?? throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.cart-empty'), 422);

            [$paymentGatewayUrl, $paymentData] = $this->resolvePaymentGateway($cart, $paymentMethodConfig, $input);

            return $this->paymentMethodOutput([
                'id' => (string) $cart->id,
                'success' => true,
                'message' => __('bagistoapi::app.graphql.checkout.payment-method-saved'),
                'cart_token' => $this->resolveCartToken($cart),
                'payment_method' => (string) ($cart->payment?->method ?? ''),
                'payment_gateway_url' => $paymentGatewayUrl,
                'payment_data' => $paymentData,
            ]);
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            report($exception);

            throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.payment-method-save-failed'), 422, $exception);
        }
    }

    /**
     * Resolve where the customer pays and the data the gateway needs, for the saved payment method.
     *
     * @return array{0: ?string, 1: ?string}
     */
    private function resolvePaymentGateway($cart, array $paymentMethodConfig, CheckoutAddressInput $input): array
    {
        if (! $cart->payment) {
            return [null, null];
        }

        $paymentMethodClass = app($paymentMethodConfig['class']);

        if (
            ! is_callable([$paymentMethodClass, 'getPaymentUrl'])
            || ! is_callable([$paymentMethodClass, 'getPaymentData'])
        ) {
            return [Payment::getRedirectUrl($cart) ?: null, null];
        }

        $paymentData = $this->applyReturnUrls($paymentMethodClass->getPaymentData($cart), $paymentMethodClass, $input);

        return [$paymentMethodClass->getPaymentUrl(), json_encode($paymentData)];
    }

    /**
     * Add the storefront return URLs to the payment data and sign it when the gateway supports it.
     */
    private function applyReturnUrls(array $paymentData, object $paymentMethodClass, CheckoutAddressInput $input): array
    {
        $returnUrls = array_filter([
            'surl' => $input->paymentSuccessUrl,
            'furl' => $input->paymentFailureUrl,
            'curl' => $input->paymentCancelUrl,
        ]);

        if (! $returnUrls) {
            return $paymentData;
        }

        $paymentData = array_merge($paymentData, $returnUrls);

        if (method_exists($paymentMethodClass, 'generateHash')) {
            $paymentData['hash'] = $paymentMethodClass->generateHash(
                $paymentData['txnid'],
                $paymentData['amount'],
                $paymentData['productinfo'],
                $paymentData['firstname'],
                $paymentData['email'],
                $paymentData['udf1']
            );
        }

        return $paymentData;
    }

    /**
     * Create order from cart data.
     */
    private function createOrder($cart, CheckoutAddressInput $input)
    {
        try {
            Cart::setCart($cart);

            $this->assertCartHasNoErrors();

            Cart::collectTotals();

            $cart = Cart::getCart() ?? throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.cart-empty'), 422);

            $this->validateOrderCreation($cart, $input);

            if ($cart->payment?->method === 'paypal_smart_button') {
                throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.paypal-smart-button-payment-flow'), 422);
            }

            if ($redirectUrl = Payment::getRedirectUrl($cart)) {
                return $this->orderOutput([
                    'id' => $cart->id,
                    'cart_token' => $this->resolveCartToken($cart),
                    'redirect' => true,
                    'redirect_url' => $redirectUrl,
                    'success' => true,
                    'message' => __('bagistoapi::app.graphql.checkout.order-redirect-required'),
                ]);
            }

            $orderData = $this->buildOrderDataFromCart($cart);
            try {
                $order = $this->orderRepository->create($orderData);
            } catch (CouponUsageLimitExceededException $exception) {
                Cart::removeCouponCode();

                Cart::collectTotals();

                throw new InvalidInputException(__('shop::app.checkout.coupon.usage-limit-exceeded'));
            }

            if (
                ! $order
                || ! $order->id
            ) {
                throw new \Exception(__('bagistoapi::app.graphql.checkout.order-creation-failed'));
            }

            $orderId = $order->id;
            $order = $this->orderRepository->find($orderId);

            if (! $order) {
                throw new \Exception(__('bagistoapi::app.graphql.checkout.order-retrieval-failed', ['orderId' => $orderId]));
            }

            Cart::deActivateCart();

            return $this->orderOutput([
                'id' => $cart->id,
                'cart_token' => $this->resolveCartToken($cart),
                'order_id' => (string) $order->id,
                'redirect' => false,
                'redirect_url' => null,
                'success' => true,
                'message' => __('bagistoapi::app.graphql.checkout.order-placed'),
            ]);
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            report($exception);

            throw new InvalidInputException(__('bagistoapi::app.graphql.checkout.order-creation-error'), 422, $exception);
        }
    }

    /**
     * Build a CheckoutAddressInput DTO from the incoming REST request body.
     */
    private function buildCheckoutAddressInputFromRequest($request): CheckoutAddressInput
    {
        $input = new CheckoutAddressInput;

        $body = [];
        if (
            $request
            && method_exists($request, 'all')
        ) {
            $body = $request->all();
        }
        if (empty($body)) {
            $body = request()->all();
        }

        $fields = [
            'billingFirstName', 'billingLastName', 'billingEmail', 'billingCompanyName', 'billingVatId',
            'billingAddress', 'billingCountry', 'billingState', 'billingCity',
            'billingPostcode', 'billingPhoneNumber',
            'shippingFirstName', 'shippingLastName', 'shippingEmail', 'shippingCompanyName',
            'shippingAddress', 'shippingCountry', 'shippingState', 'shippingCity',
            'shippingPostcode', 'shippingPhoneNumber',
            'shippingMethod', 'paymentMethod',
            'paymentSuccessUrl', 'paymentFailureUrl', 'paymentCancelUrl',
        ];

        foreach ($fields as $field) {
            if (array_key_exists($field, $body)) {
                $input->{$field} = $body[$field];
            }
        }

        if (array_key_exists('useForShipping', $body)) {
            $input->useForShipping = filter_var($body['useForShipping'], FILTER_VALIDATE_BOOLEAN);
        }

        return $input;
    }

    /**
     * Build CheckoutAddressOutput from cart address models.
     */
    private function buildAddressOutput($billingAddress = null, $shippingAddress = null)
    {
        $output = new CheckoutAddressOutput;
        $output->success = true;
        $output->message = __('bagistoapi::app.graphql.checkout.address-saved');

        if ($billingAddress) {
            $output->id = $billingAddress->id;
            $output->cart_token = $this->resolveCartToken($billingAddress->cart);
            $output->customer_id = $billingAddress->cart->customer_id;

            $output->billing_first_name = (string) ($billingAddress->first_name ?? '');
            $output->billing_last_name = (string) ($billingAddress->last_name ?? '');
            $output->billing_email = (string) ($billingAddress->email ?? '');
            $output->billing_company_name = (string) ($billingAddress->company_name ?? '');
            $output->billing_vat_id = $billingAddress->vat_id;
            $output->billing_address = (string) ($billingAddress->address ?? '');
            $output->billing_country = (string) ($billingAddress->country ?? '');
            $output->billing_state = (string) ($billingAddress->state ?? '');
            $output->billing_city = (string) ($billingAddress->city ?? '');
            $output->billing_postcode = (string) ($billingAddress->postcode ?? '');
            $output->billing_phone_number = (string) ($billingAddress->phone ?? '');
        }

        if ($shippingAddress) {
            $output->shipping_first_name = (string) ($shippingAddress->first_name ?? '');
            $output->shipping_last_name = (string) ($shippingAddress->last_name ?? '');
            $output->shipping_email = (string) ($shippingAddress->email ?? '');
            $output->shipping_company_name = (string) ($shippingAddress->company_name ?? '');
            $output->shipping_address = (string) ($shippingAddress->address ?? '');
            $output->shipping_country = (string) ($shippingAddress->country ?? '');
            $output->shipping_state = (string) ($shippingAddress->state ?? '');
            $output->shipping_city = (string) ($shippingAddress->city ?? '');
            $output->shipping_postcode = (string) ($shippingAddress->postcode ?? '');
            $output->shipping_phone_number = (string) ($shippingAddress->phone ?? '');
        }

        return $output;
    }

    /**
     * Shipping method output.
     */
    private function shippingMethodOutput(array $data): CheckoutShippingMethodOutput
    {
        $output = new CheckoutShippingMethodOutput;

        foreach ($data as $property => $value) {
            $output->{$property} = $value;
        }

        return $output;
    }

    /**
     * Payment method output.
     */
    private function paymentMethodOutput(array $data): CheckoutPaymentMethodOutput
    {
        $output = new CheckoutPaymentMethodOutput;

        foreach ($data as $property => $value) {
            $output->{$property} = $value;
        }

        return $output;
    }

    /**
     * Order output.
     */
    private function orderOutput(array $data): CheckoutOrderOutput
    {
        $output = new CheckoutOrderOutput;

        foreach ($data as $property => $value) {
            $output->{$property} = $value;
        }

        return $output;
    }
}
