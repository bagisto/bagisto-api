<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\Web;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;
use Webkul\BagistoApi\Admin\Models\AdminApiAudit;
use Webkul\Core\Models\Currency;
use Webkul\User\Models\Admin;
use Webkul\User\Models\Role;

class AuditHistoryUiTest extends TestCase
{
    /**
     * Test index requires authentication.
     */
    public function test_index_requires_authentication(): void
    {
        $this->get(route('admin.settings.api_audit.index'))
            ->assertRedirect(route('admin.session.create'));
    }

    /**
     * Test index renders with no 500.
     */
    public function test_index_renders_with_no_500(): void
    {
        $this->actingAdmin();
        $this->seedAudit();

        $this->get(route('admin.settings.api_audit.index'))->assertOk();
    }

    /**
     * Test index renders with empty table.
     */
    public function test_index_renders_with_empty_table(): void
    {
        $this->actingAdmin();
        AdminApiAudit::query()->delete();

        $this->get(route('admin.settings.api_audit.index'))->assertOk();
    }

    /**
     * Test datagrid ajax renders with no 500.
     */
    public function test_datagrid_ajax_renders_with_no_500(): void
    {
        $this->actingAdmin();
        $this->seedAudit();

        $this->get(route('admin.settings.api_audit.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();
    }

    /**
     * Test detail view shows before after.
     */
    public function test_detail_view_shows_before_after(): void
    {
        $this->actingAdmin();
        $audit = $this->seedAudit();

        $this->get(route('admin.settings.api_audit.view', $audit->id))
            ->assertOk()
            ->assertSee('Old')
            ->assertSee('New');
    }

    /**
     * Test detail view shows the token kind and channel.
     */
    public function test_detail_view_shows_token_kind_and_channel(): void
    {
        $this->actingAdmin();
        $audit = $this->seedAudit();

        $this->get(route('admin.settings.api_audit.view', $audit->id))
            ->assertOk()
            ->assertSee(trans('bagistoapi::app.admin.api-audit.token-kinds.api-token'))
            ->assertSee(trans('bagistoapi::app.admin.api-audit.channels.rest'));
    }

    /**
     * Test datagrid filters by token kind.
     */
    public function test_datagrid_filters_by_token_kind(): void
    {
        $this->actingAdmin();
        $apiToken = $this->seedAudit();
        $session = $this->seedAudit(['token_kind' => AdminApiAudit::TOKEN_KIND_SESSION]);

        $response = $this->getJson(route('admin.settings.api_audit.index', [
            'filters' => ['token_kind' => [AdminApiAudit::TOKEN_KIND_SESSION]],
        ]), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();

        $ids = collect($response->json('records'))->pluck('id')->all();

        expect($ids)->toContain($session->id);
        expect($ids)->not->toContain($apiToken->id);
    }

    /**
     * Test index denied without the audit permission.
     */
    public function test_index_denied_without_permission(): void
    {
        $role = Role::create([
            'name' => 'No audit '.uniqid(),
            'permission_type' => 'custom',
            'permissions' => ['settings'],
        ]);
        $admin = Admin::factory()->create(['role_id' => $role->id]);
        $this->actingAs($admin, 'admin');

        $response = $this->get(route('admin.settings.api_audit.index'));

        expect(in_array($response->getStatusCode(), [401, 403, 302], true))->toBeTrue();
    }

    /**
     * Test detail view does not 500 on null values.
     */
    public function test_detail_view_does_not_500_on_null_values(): void
    {
        $this->actingAdmin();
        $audit = $this->seedAudit([
            'auditable_type' => null,
            'auditable_id' => null,
            'old_values' => null,
            'new_values' => null,
            'event' => 'deleted',
            'admin_name' => null,
            'token_name' => null,
        ]);

        $this->get(route('admin.settings.api_audit.view', $audit->id))->assertOk();
    }

    /**
     * Test detail view 404 on missing.
     */
    public function test_detail_view_404_on_missing(): void
    {
        $this->actingAdmin();
        $this->get(route('admin.settings.api_audit.view', 99999999))->assertNotFound();
    }

    /**
     * Test mass delete removes selected rows.
     */
    public function test_mass_delete_removes_selected_rows(): void
    {
        $this->actingAdmin();
        $a = $this->seedAudit();
        $b = $this->seedAudit();

        $this->post(route('admin.settings.api_audit.mass_delete'), ['indices' => [$a->id]])
            ->assertOk();

        expect(AdminApiAudit::find($a->id))->toBeNull();
        expect(AdminApiAudit::find($b->id))->not->toBeNull();
    }

    /**
     * Test mass delete denied without permission.
     */
    public function test_mass_delete_denied_without_permission(): void
    {
        $role = Role::create([
            'name' => 'Limited '.uniqid(),
            'permission_type' => 'custom',
            'permissions' => ['settings', 'settings.api', 'settings.api.audit'],
        ]);
        $admin = Admin::factory()->create(['role_id' => $role->id]);
        $this->actingAs($admin, 'admin');

        $row = $this->seedAudit();

        $response = $this->post(route('admin.settings.api_audit.mass_delete'), ['indices' => [$row->id]]);

        expect(in_array($response->getStatusCode(), [401, 403, 302], true))->toBeTrue();
        expect(AdminApiAudit::find($row->id))->not->toBeNull();
    }

    /**
     * Test cleanup older than deletes old keeps recent.
     */
    public function test_cleanup_older_than_deletes_old_keeps_recent(): void
    {
        $this->actingAdmin();
        $old = $this->seedAudit(['created_at' => Carbon::now()->subDays(120)]);
        $recent = $this->seedAudit(['created_at' => Carbon::now()->subDays(2)]);

        $this->post(route('admin.settings.api_audit.cleanup'), ['days' => 30])
            ->assertRedirect(route('admin.settings.api_audit.index'));

        expect(AdminApiAudit::find($old->id))->toBeNull();
        expect(AdminApiAudit::find($recent->id))->not->toBeNull();
    }

    /**
     * Test cleanup requires input.
     */
    public function test_cleanup_requires_input(): void
    {
        $this->actingAdmin();
        $row = $this->seedAudit();

        $this->post(route('admin.settings.api_audit.cleanup'), [])
            ->assertRedirect(route('admin.settings.api_audit.index'));

        expect(AdminApiAudit::find($row->id))->not->toBeNull();
    }

    /**
     * Acting admin.
     */
    protected function actingAdmin(): Admin
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');

        return $admin;
    }

    /**
     * Seed audit.
     */
    protected function seedAudit(array $overrides = []): AdminApiAudit
    {
        return AdminApiAudit::create(array_merge([
            'history_id' => (string) Str::uuid(),
            'version_id' => 1,
            'event' => 'updated',
            'auditable_type' => Currency::class,
            'auditable_id' => 5,
            'old_values' => ['name' => 'Old'],
            'new_values' => ['name' => 'New'],
            'user_type' => Admin::class,
            'user_id' => 1,
            'admin_name' => 'Jane Admin',
            'token_id' => 3,
            'token_name' => 'CI Token',
            'token_kind' => AdminApiAudit::TOKEN_KIND_API_TOKEN,
            'channel' => AdminApiAudit::CHANNEL_REST,
            'method' => 'PUT',
            'url' => 'https://store.test/api/admin/settings/currencies/5',
            'ip_address' => '203.0.113.4',
            'user_agent' => 'curl/8.0',
            'tags' => 'settings.currencies',
            'created_at' => now(),
        ], $overrides));
    }
}
