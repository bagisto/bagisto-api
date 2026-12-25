<?php

namespace Webkul\BagistoApi\Tests\Feature\RestApi;

use Illuminate\Support\Facades\DB;
use Webkul\BagistoApi\Tests\RestApiTestCase;

class FeatureStatusTest extends RestApiTestCase
{
    /**
     * Test gdpr status returns the current channel.
     */
    public function test_gdpr_status_returns_the_current_channel(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet('/api/shop/gdpr-status');

        $response->assertOk();

        $body = $response->json();

        expect(array_is_list($body))->toBeFalse();
        expect($body)->toHaveKeys(['id', 'channel', 'enabled']);
        expect($body['channel'])->toBe(core()->getCurrentChannel()->code);
    }

    /**
     * Test gdpr status is enabled when the store enables it.
     */
    public function test_gdpr_status_is_enabled_when_the_store_enables_it(): void
    {
        $this->seedRequiredData();
        $this->setFlag('general.gdpr.settings.enabled', '1');

        $response = $this->publicGet('/api/shop/gdpr-status');

        $response->assertOk();
        expect($response->json('enabled'))->toBeTrue();
    }

    /**
     * Test gdpr status is disabled when the store disables it.
     */
    public function test_gdpr_status_is_disabled_when_the_store_disables_it(): void
    {
        $this->seedRequiredData();
        $this->setFlag('general.gdpr.settings.enabled', null);

        $response = $this->publicGet('/api/shop/gdpr-status');

        $response->assertOk();
        expect($response->json('enabled'))->toBeFalse();
    }

    /**
     * Test eu withdrawal status returns the current channel.
     */
    public function test_eu_withdrawal_status_returns_the_current_channel(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet('/api/shop/eu-withdrawal-status');

        $response->assertOk();

        $body = $response->json();

        expect(array_is_list($body))->toBeFalse();
        expect($body)->toHaveKeys(['id', 'channel', 'enabled']);
        expect($body['channel'])->toBe(core()->getCurrentChannel()->code);
    }

    /**
     * Test eu withdrawal status is enabled when the store enables it.
     */
    public function test_eu_withdrawal_status_is_enabled_when_the_store_enables_it(): void
    {
        $this->seedRequiredData();
        $this->setFlag('sales.eu_withdrawal.general.enabled', '1', false);

        $response = $this->publicGet('/api/shop/eu-withdrawal-status');

        $response->assertOk();
        expect($response->json('enabled'))->toBeTrue();
    }

    /**
     * Test eu withdrawal status is disabled when the store disables it.
     */
    public function test_eu_withdrawal_status_is_disabled_when_the_store_disables_it(): void
    {
        $this->seedRequiredData();
        $this->setFlag('sales.eu_withdrawal.general.enabled', null, false);

        $response = $this->publicGet('/api/shop/eu-withdrawal-status');

        $response->assertOk();
        expect($response->json('enabled'))->toBeFalse();
    }

    /**
     * Set flag.
     */
    private function setFlag(string $code, ?string $value, bool $localeScoped = true): void
    {
        DB::table('core_config')->where('code', $code)->delete();

        if ($value !== null) {
            DB::table('core_config')->insert([
                'code' => $code,
                'value' => $value,
                'channel_code' => core()->getRequestedChannelCode(),
                'locale_code' => $localeScoped ? core()->getRequestedLocaleCode() : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->forgetCoreConfigCache();
    }
}
