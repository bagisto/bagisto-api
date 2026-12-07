@php
    /**
     * The printable form of a stored date, or null when it is not set.
     */
    $date = fn ($value) => $value ? core()->formatDate($value, 'd M Y, h:i A') : null;

    $status = match (true) {
        $session->isRevoked() => 'revoked',
        $session->isActive() => 'active',
        default => 'expired',
    };

    $statusClass = [
        'active' => 'label-active',
        'revoked' => 'label-canceled',
        'expired' => 'label-pending',
    ][$status];

    $field = 'bagistoapi::app.admin.api-sessions.fields.';

    $cards = [
        trans($field.'device') => [
            $field.'device' => $session->name,
            $field.'client-type' => trans('bagistoapi::app.admin.api-sessions.client-types.'.$session->client_type),
            $field.'ip-address' => $session->ip_address,
            $field.'user-agent' => $session->user_agent,
        ],

        trans('bagistoapi::app.admin.api-tokens.view.usage') => [
            $field.'last-used-at' => $date($session->last_used_at),
            $field.'last-channel' => $session->last_channel ? trans('bagistoapi::app.admin.api-tokens.channels.'.$session->last_channel) : null,
            $field.'last-ip-address' => $session->last_ip_address,
            $field.'last-user-agent' => $session->last_user_agent,
        ],
    ];

    $dates = array_filter([
        $field.'created-at' => $date($session->created_at),
        $field.'refresh-expires-at' => $date($session->refresh_expires_at),
        $field.'expires-at' => $date($session->expires_at),
        'bagistoapi::app.admin.api-tokens.fields.revoked-at' => $date($session->revoked_at),
    ]);

    $empty = trans('bagistoapi::app.admin.api-tokens.view.not-yet');
@endphp

<x-admin::layouts>
    <x-slot:title>
        @lang('bagistoapi::app.admin.customer-api-sessions.index.title') #{{ $session->id }}
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <div class="flex items-center gap-2.5">
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('bagistoapi::app.admin.customer-api-sessions.index.title') #{{ $session->id }}
            </p>

            <span class="{{ $statusClass }}">
                @lang('bagistoapi::app.admin.api-tokens.status.'.$status)
            </span>
        </div>

        <a
            href="{{ route('admin.customers.api_sessions.index') }}"
            class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
        >
            @lang('bagistoapi::app.admin.api-tokens.view.back-btn')
        </a>
    </div>

    <div class="mt-3.5 flex gap-2.5 max-xl:flex-wrap">
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            @foreach ($cards as $title => $fields)
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        {{ $title }}
                    </p>

                    <div class="grid grid-cols-2 gap-4 max-sm:grid-cols-1">
                        @foreach ($fields as $label => $value)
                            <div class="grid content-start gap-1">
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    @lang($label)
                                </p>

                                <p class="break-all font-medium text-gray-800 dark:text-white">
                                    {{ $value ?? $empty }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex w-full max-w-sm flex-col gap-2 max-xl:max-w-full">
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('bagistoapi::app.admin.customer-api-sessions.fields.customer')
                </p>

                <div class="grid gap-1">
                    @if ($session->customer)
                        <a
                            href="{{ route('admin.customers.customers.view', $session->customer_id) }}"
                            class="font-semibold text-blue-600 hover:underline dark:text-blue-400"
                        >
                            {{ $session->customer->name }}
                        </a>

                        <p class="break-all text-gray-600 dark:text-gray-300">
                            {{ $session->customer->email }}
                        </p>
                    @else
                        <p class="text-gray-600 dark:text-gray-300">
                            {{ $empty }}
                        </p>
                    @endif

                    <p class="text-gray-600 dark:text-gray-300">
                        @lang('bagistoapi::app.admin.customer-api-sessions.fields.channel'): {{ $session->channel?->code ?? $empty }}
                    </p>
                </div>
            </div>

            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('bagistoapi::app.admin.api-tokens.view.details')
                </p>

                <div class="grid gap-3">
                    @foreach ($dates as $label => $value)
                        <div class="flex justify-between gap-4 max-sm:flex-wrap">
                            <p class="text-gray-500 dark:text-gray-400">
                                @lang($label)
                            </p>

                            <p class="font-medium text-gray-800 dark:text-white">
                                {{ $value }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-admin::layouts>
