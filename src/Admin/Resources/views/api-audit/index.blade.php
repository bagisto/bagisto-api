<x-admin::layouts>
    <x-slot:title>
        @lang('bagistoapi::app.admin.api-audit.index.title')
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <div class="grid max-w-3xl gap-1.5 mt-3">
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('bagistoapi::app.admin.api-audit.index.title')
            </p>

            <p class="text-sm text-gray-600 dark:text-gray-300">
                @lang('bagistoapi::app.admin.api-audit.index.info')
            </p>
        </div>

        @if (\Webkul\BagistoApi\Admin\Helper\AdminAuthHelper::hasPermission(auth()->guard('admin')->user(), 'settings.api.audit.delete'))
            <form
                method="POST"
                action="{{ route('admin.settings.api_audit.cleanup') }}"
                class="shrink-0"
            >
                @csrf

                <x-admin::modal>
                    <x-slot:toggle>
                        <button
                            type="button"
                            class="secondary-button whitespace-nowrap"
                        >
                            @lang('bagistoapi::app.admin.api-audit.index.cleanup-btn')
                        </button>
                    </x-slot>

                    <x-slot:header>
                        <p class="text-lg font-bold text-gray-800 dark:text-white">
                            @lang('bagistoapi::app.admin.api-audit.index.cleanup-btn')
                        </p>
                    </x-slot>

                    <x-slot:content>
                        <div class="grid gap-2.5 py-2">
                            <label
                                for="days"
                                class="text-sm font-medium text-gray-800 dark:text-white"
                            >
                                @lang('bagistoapi::app.admin.api-audit.index.cleanup-days')
                            </label>

                            <input
                                type="number"
                                id="days"
                                name="days"
                                min="0"
                                value="90"
                                required
                                class="w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                            />

                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                @lang('bagistoapi::app.admin.api-audit.index.cleanup-confirm')
                            </p>
                        </div>
                    </x-slot>

                    <x-slot:footer>
                        <button
                            type="submit"
                            class="primary-button"
                        >
                            @lang('admin::app.components.modal.confirm.agree-btn')
                        </button>
                    </x-slot>
                </x-admin::modal>
            </form>
        @endif
    </div>

    {!! view_render_event('bagisto.admin.settings.api_audit.list.before') !!}

    <x-admin::datagrid :src="route('admin.settings.api_audit.index')" />

    {!! view_render_event('bagisto.admin.settings.api_audit.list.after') !!}
</x-admin::layouts>
