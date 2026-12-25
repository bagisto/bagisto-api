<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Webkul\BagistoApi\Dto\ResetPasswordInput;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Exception\OperationFailedException;
use Webkul\BagistoApi\Models\ResetPassword;
use Webkul\BagistoApi\Services\CustomerAuth\CustomerApiAuthService;
use Webkul\Core\Helpers\SessionPurger;
use Webkul\Customer\Repositories\CustomerRepository;

class ResetPasswordProcessor implements ProcessorInterface
{
    /**
     * Create a new processor instance.
     */
    public function __construct(
        protected CustomerRepository $customerRepository
    ) {}

    /**
     * Reset a customer's password on the current channel with the emailed token, signing out every
     * session and revoking every API token the customer holds, as core's reset does.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        $isRestPost = $operation instanceof Post;
        $isGraphQlMutation = $operation->getName() === 'reset';

        if (
            ! $isRestPost
            && ! $isGraphQlMutation
        ) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.forgot-password.invalid-operation'));
        }

        if (
            $isRestPost
            && ! $data instanceof ResetPasswordInput
        ) {
            $input = new ResetPasswordInput;
            $input->token = (string) (request()->input('token') ?? '');
            $input->email = (string) (request()->input('email') ?? '');
            $input->password = (string) (request()->input('password') ?? '');
            $input->password_confirmation = (string) (request()->input('password_confirmation') ?? '');
            $data = $input;
        }

        if (! ($data instanceof ResetPasswordInput)) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.forgot-password.invalid-input-data'));
        }

        $passwordConfirmation = $data->password_confirmation ?? '';

        $dataArray = [
            'token' => $data->token ?? '',
            'email' => $data->email ?? '',
            'password' => $data->password ?? '',
            'password_confirmation' => $passwordConfirmation,
        ];

        $validator = Validator::make($dataArray, [
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
            'password_confirmation' => ['required', 'same:password'],
        ]);

        if ($validator->fails()) {
            throw new InvalidInputException($validator->errors()->first(), 422);
        }

        try {
            $credentials = [
                'token' => $data->token,
                'email' => $data->email,
                'password' => $data->password,
                'password_confirmation' => $passwordConfirmation,
                'channel_id' => core()->getCurrentChannel()->id,
            ];

            $response = $this->broker()->reset($credentials, function ($customer, $password) {
                app(CustomerApiAuthService::class)->passwordReset($customer);

                $customer->password = Hash::make($password);
                $customer->setRememberToken(Str::random(60));
                $customer->save();

                app(SessionPurger::class)->forget('customer', $customer->id);

                event(new PasswordReset($customer));
            });
        } catch (\Exception $exception) {
            report($exception);

            throw new OperationFailedException(__('bagistoapi::app.graphql.reset-password.failed'), 0, $exception);
        }

        if ($response !== Password::PASSWORD_RESET) {
            throw new InvalidInputException(trans($response), 422);
        }

        $customer = $this->customerRepository->findOneWhere([
            'email' => $data->email,
            'channel_id' => core()->getCurrentChannel()->id,
        ]);

        if ($customer) {
            Event::dispatch('customer.password.update.after', $customer);
        }

        return $this->output([
            'success' => true,
            'message' => trans($response),
        ]);
    }

    /**
     * Get the password broker for customers.
     */
    private function broker()
    {
        return Password::broker('customers');
    }

    /**
     * Build the response object from the result.
     */
    private function output(array $data): ResetPassword
    {
        $output = new ResetPassword;

        foreach ($data as $property => $value) {
            $output->{$property} = $value;
        }

        return $output;
    }
}
