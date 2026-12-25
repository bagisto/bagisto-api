<?php

namespace Webkul\BagistoApi\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Webkul\BagistoApi\Dto\VerifyAccountInput;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Models\VerifyAccount;
use Webkul\Customer\Repositories\CustomerRepository;
use Webkul\Shop\Mail\Customer\RegistrationNotification;

class VerifyAccountProcessor implements ProcessorInterface
{
    /**
     * Create a new processor instance.
     */
    public function __construct(
        protected CustomerRepository $customerRepository
    ) {}

    /**
     * Verify a customer's account with the emailed token.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        $isRestPost = $operation instanceof Post;
        $isGraphQlMutation = $operation->getName() === 'confirm';

        if (
            ! $isRestPost
            && ! $isGraphQlMutation
        ) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.forgot-password.invalid-operation'));
        }

        if (
            $isRestPost
            && ! $data instanceof VerifyAccountInput
        ) {
            $input = new VerifyAccountInput;
            $input->token = (string) (request()->input('token') ?? '');
            $data = $input;
        }

        if (! ($data instanceof VerifyAccountInput)) {
            throw new InvalidInputException(__('bagistoapi::app.graphql.forgot-password.invalid-input-data'));
        }

        $validator = Validator::make(['token' => $data->token ?? ''], [
            'token' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            throw new InvalidInputException($validator->errors()->first(), 422);
        }

        $customer = $this->customerRepository->findOneByField('token', $data->token);

        if (! $customer) {
            throw new InvalidInputException(trans('shop::app.customers.signup-form.verify-failed'), 422);
        }

        $this->customerRepository->update([
            'is_verified' => 1,
            'token' => null,
        ], $customer->id);

        if ((bool) core()->getConfigData('emails.general.notifications.emails.general.notifications.registration')) {
            try {
                Mail::queue(new RegistrationNotification($customer));
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        $this->customerRepository->syncNewRegisteredCustomerInformation($customer);

        return $this->output([
            'success' => true,
            'message' => trans('shop::app.customers.signup-form.verified'),
        ]);
    }

    /**
     * Build the response object from the result.
     */
    private function output(array $data): VerifyAccount
    {
        $output = new VerifyAccount;

        foreach ($data as $property => $value) {
            $output->{$property} = $value;
        }

        return $output;
    }
}
