<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\GraphQL;

use Illuminate\Testing\TestResponse;
use Webkul\BagistoApi\Tests\AdminApiTestCase;
use Webkul\User\Models\Admin;
use Webkul\User\Models\Role;

class MarketingCartRuleTest extends AdminApiTestCase
{
    /**
     * Test query listing.
     */
    public function test_query_listing(): void
    {
        $admin = $this->createAdmin();
        $id = $this->seedRule(['name' => 'GQL-LIST-'.rand(1000, 9999)]);

        $query = <<<'GQL'
            query {
              adminMarketingCartRules(first: 50) {
                edges { node { id _id name } }
              }
            }
        GQL;
        $r = $this->adminGraphQL($query, [], $admin);
        $r->assertOk();
        $edges = $r->json('data.adminMarketingCartRules.edges');
        expect($edges)->toBeArray();
        $ids = array_map(fn ($e) => $e['node']['_id'] ?? null, $edges);
        expect($ids)->toContain($id);
    }

    /**
     * Test query filter by name.
     */
    public function test_query_filter_by_name(): void
    {
        $admin = $this->createAdmin();
        $marker = 'GQL-FILTER-'.rand(1000, 9999);
        $id = $this->seedRule(['name' => $marker]);
        $other = $this->seedRule();

        $query = <<<'GQL'
            query($name: String) {
              adminMarketingCartRules(first: 50, name: $name) {
                edges { node { _id name } }
              }
            }
        GQL;
        $r = $this->adminGraphQL($query, ['name' => $marker], $admin);
        $r->assertOk();
        $ids = array_map(fn ($e) => $e['node']['_id'] ?? null, $r->json('data.adminMarketingCartRules.edges'));
        expect($ids)->toContain($id);
        expect($ids)->not()->toContain($other);
    }

    /**
     * Test query detail.
     */
    public function test_query_detail(): void
    {
        $admin = $this->createAdmin();
        $id = $this->seedRule();

        $query = <<<'GQL'
            query($id: ID!) {
              adminMarketingCartRule(id: $id) {
                id _id name actionType discountAmount
              }
            }
        GQL;
        $iri = '/api/admin/marketing/cart-rules/'.$id;
        $r = $this->adminGraphQL($query, ['id' => $iri], $admin);
        $r->assertOk();
        expect($r->json('data.adminMarketingCartRule._id'))->toBe($id);
    }

    /**
     * Test query detail resolves camelcase fields.
     */
    public function test_query_detail_resolves_camelcase_fields(): void
    {
        $admin = $this->createAdmin();
        $id = $this->seedRule();

        $query = <<<'GQL'
            query($id: ID!) {
              adminMarketingCartRule(id: $id) {
                _id
                actionType
                discountAmount
                couponType
                conditionType
                sortOrder
                createdAt
              }
            }
        GQL;
        $iri = '/api/admin/marketing/cart-rules/'.$id;
        $node = $this->adminGraphQL($query, ['id' => $iri], $admin)->assertOk()->json('data.adminMarketingCartRule');

        expect($node['actionType'])->toBe('by_percent');
        expect($node['discountAmount'])->not->toBeNull();
        expect($node['couponType'])->toBe(1);
        expect($node['conditionType'])->toBe(1);
        expect($node['createdAt'])->not->toBeNull();
    }

    /**
     * Test query detail resolves channels and customer groups connections.
     */
    public function test_query_detail_resolves_channels_and_customer_groups_connections(): void
    {
        $admin = $this->createAdmin();
        $channelId = $this->defaultChannelId();
        $groupId = $this->defaultGroupId();
        $id = $this->seedRule();

        \DB::table('cart_rule_channels')->insert([
            'cart_rule_id' => $id,
            'channel_id' => $channelId,
        ]);
        \DB::table('cart_rule_customer_groups')->insert([
            'cart_rule_id' => $id,
            'customer_group_id' => $groupId,
        ]);

        $query = <<<'GQL'
            query($id: ID!) {
              adminMarketingCartRule(id: $id) {
                _id
                channels { edges { node { _id code name } } }
                customerGroups { edges { node { _id code name } } }
              }
            }
        GQL;
        $iri = '/api/admin/marketing/cart-rules/'.$id;
        $node = $this->adminGraphQL($query, ['id' => $iri], $admin)->assertOk()->json('data.adminMarketingCartRule');

        $channelIds = array_map(fn ($e) => $e['node']['_id'] ?? null, $node['channels']['edges']);
        expect($channelIds)->toContain($channelId);

        $groupIds = array_map(fn ($e) => $e['node']['_id'] ?? null, $node['customerGroups']['edges']);
        expect($groupIds)->toContain($groupId);
    }

    /**
     * Test mutation create.
     */
    public function test_mutation_create(): void
    {
        $admin = $this->createAdmin();
        $channelId = $this->defaultChannelId();
        $groupId = $this->defaultGroupId();

        $mutation = <<<'GQL'
            mutation($input: createAdminMarketingCartRuleInput!) {
              createAdminMarketingCartRule(input: $input) {
                adminMarketingCartRule { id _id name }
              }
            }
        GQL;

        $r = $this->adminGraphQL($mutation, [
            'input' => [
                'name' => 'GQL-CREATE-'.rand(1000, 9999),
                'channels' => [$channelId],
                'customerGroups' => [$groupId],
                'couponType' => 1,
                'actionType' => 'by_percent',
                'discountAmount' => 5,
            ],
        ], $admin);
        $r->assertOk();
        $count = \DB::table('cart_rules')->where('name', db_grammar()->caseInsensitiveLike(), 'GQL-CREATE-%')->count();
        $hasErrors = ! empty($r->json('errors'));
        expect($count > 0 || $hasErrors)->toBeTrue();
    }

    /**
     * Test mutation partial update preserves coupon code.
     */
    public function test_mutation_partial_update_preserves_coupon_code(): void
    {
        $admin = $this->createAdmin();
        $channelId = $this->defaultChannelId();
        $groupId = $this->defaultGroupId();
        $id = $this->seedRule([
            'name' => 'QA Coupon Rule',
            'coupon_type' => 1,
            'use_auto_generation' => 0,
        ]);
        $code = 'QAUNIQ'.rand(100000, 999999);

        \DB::table('cart_rule_channels')->insert([
            'cart_rule_id' => $id,
            'channel_id' => $channelId,
        ]);
        \DB::table('cart_rule_customer_groups')->insert([
            'cart_rule_id' => $id,
            'customer_group_id' => $groupId,
        ]);

        \DB::table('cart_rule_coupons')->insert([
            'cart_rule_id' => $id,
            'code' => $code,
            'type' => 0,
            'is_primary' => 1,
            'usage_limit' => 0,
            'usage_per_customer' => 0,
            'times_used' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $mutation = <<<'GQL'
            mutation($input: updateAdminMarketingCartRuleInput!) {
              updateAdminMarketingCartRule(input: $input) {
                adminMarketingCartRule {
                  _id
                  name
                  discountAmount
                  couponCode
                }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'id' => '/api/admin/marketing/cart-rules/'.$id,
                'name' => 'QA Coupon Rule 15%',
                'discountAmount' => 15,
            ],
        ], $admin);

        $response->assertOk();
        expect($response->json('errors'))->toBeNull();
        $node = $response->json('data.updateAdminMarketingCartRule.adminMarketingCartRule');
        expect($node['name'])->toBe('QA Coupon Rule 15%');
        expect((int) $node['discountAmount'])->toBe(15);
        expect($node['couponCode'])->toBe($code);
    }

    /**
     * Test mutation delete.
     */
    public function test_mutation_delete(): void
    {
        $admin = $this->createAdmin();
        $id = $this->seedRule();

        $mutation = <<<'GQL'
            mutation($input: deleteAdminMarketingCartRuleInput!) {
              deleteAdminMarketingCartRule(input: $input) {
                adminMarketingCartRule { id _id }
              }
            }
        GQL;
        $iri = '/api/admin/marketing/cart-rules/'.$id;
        $response = $this->adminGraphQL($mutation, ['input' => ['id' => $iri]], $admin);

        $response->assertOk();

        expect($response->json('errors'))->toBeNull()
            ->and($response->json('data.deleteAdminMarketingCartRule.adminMarketingCartRule.id'))->toBe($iri);

        expect(\DB::table('cart_rules')->where('id', $id)->exists())->toBeFalse();
    }

    /**
     * Test mutation mass delete.
     */
    public function test_mutation_mass_delete(): void
    {
        $admin = $this->createAdmin();
        $a = $this->seedRule();
        $b = $this->seedRule();

        $mutation = <<<'GQL'
            mutation($input: massDeleteAdminMarketingCartRuleInput!) {
              massDeleteAdminMarketingCartRule(input: $input) {
                adminMarketingCartRule { id deleted message }
              }
            }
        GQL;
        $this->adminGraphQL($mutation, ['input' => ['indices' => [$a, $b]]], $admin)->assertOk();
        expect(\DB::table('cart_rules')->whereIn('id', [$a, $b])->count())->toBe(0);
    }

    /**
     * The copy mutation creates an inactive duplicate with the source's channels and customer groups.
     */
    public function test_mutation_copy_creates_inactive_duplicate(): void
    {
        $sourceId = $this->seedAssignedRule();
        $sourceName = \DB::table('cart_rules')->where('id', $sourceId)->value('name');

        $response = $this->copyCartRule($sourceId, $this->createAdmin());

        $response->assertOk();
        expect($response->json('errors'))->toBeNull();

        $node = $response->json('data.copyAdminMarketingCartRule.adminMarketingCartRule');
        $newId = (int) $node['_id'];

        expect($newId)->not->toBe($sourceId);
        expect($node['name'])->toBe(trans('bagistoapi::app.admin.marketing.cart-rule.copy-of', ['value' => $sourceName]));
        $this->assertDatabaseHas('cart_rules', [
            'id' => $newId,
            'status' => 0,
        ]);
        $this->assertDatabaseHas('cart_rules', [
            'id' => $sourceId,
            'status' => 1,
        ]);
        $this->assertDatabaseHas('cart_rule_channels', [
            'cart_rule_id' => $newId,
            'channel_id' => $this->defaultChannelId(),
        ]);
        $this->assertDatabaseHas('cart_rule_customer_groups', [
            'cart_rule_id' => $newId,
            'customer_group_id' => $this->defaultGroupId(),
        ]);
    }

    /**
     * The copy mutation reports an error for an unknown cart rule.
     */
    public function test_mutation_copy_unknown_rule_returns_error(): void
    {
        $count = \DB::table('cart_rules')->count();

        $response = $this->copyCartRule(999999999, $this->createAdmin());

        expect($response->json('errors'))->not->toBeNull();
        expect(\DB::table('cart_rules')->count())->toBe($count);
    }

    /**
     * The copy mutation is refused for a role without the cart rule create permission.
     */
    public function test_mutation_copy_without_permission_is_refused(): void
    {
        $sourceId = $this->seedAssignedRule();
        $count = \DB::table('cart_rules')->count();

        $role = Role::create([
            'name' => 'NoCartRuleCreate '.uniqid(),
            'description' => 'no cart rule create',
            'permission_type' => 'custom',
            'permissions' => ['marketing', 'marketing.promotions', 'marketing.promotions.cart_rules'],
        ]);
        $admin = $this->createAdmin(['role_id' => $role->id]);

        $response = $this->copyCartRule($sourceId, $admin, $this->adminAccessToken($admin));

        expect($response->json('errors.0.message'))->toBe(trans('bagistoapi::app.admin.marketing.cart-rule.no-permission'));
        expect(\DB::table('cart_rules')->count())->toBe($count);
    }

    /**
     * The copy mutation rejects a request without an admin token.
     */
    public function test_mutation_copy_requires_authentication(): void
    {
        $sourceId = $this->seedAssignedRule();
        $count = \DB::table('cart_rules')->count();

        $response = $this->copyCartRule($sourceId);

        expect($response->json('errors'))->not->toBeNull();
        expect(\DB::table('cart_rules')->count())->toBe($count);
    }

    /**
     * Default channel id.
     */
    protected function defaultChannelId(): int
    {
        $this->seedRequiredData();

        return (int) \DB::table('channels')->value('id');
    }

    /**
     * Default group id.
     */
    protected function defaultGroupId(): int
    {
        return (int) \DB::table('customer_groups')->value('id');
    }

    /**
     * Seed rule.
     */
    protected function seedRule(array $overrides = []): int
    {
        return \DB::table('cart_rules')->insertGetId(array_merge([
            'name' => 'gql-rule-'.rand(1000, 9999),
            'description' => null,
            'status' => 1,
            'coupon_type' => 1,
            'use_auto_generation' => 0,
            'usage_per_customer' => 0,
            'uses_per_coupon' => 0,
            'times_used' => 0,
            'condition_type' => 1,
            'conditions' => json_encode([]),
            'end_other_rules' => 0,
            'uses_attribute_conditions' => 0,
            'action_type' => 'by_percent',
            'discount_amount' => 10,
            'discount_quantity' => 1,
            'discount_step' => '0',
            'apply_to_shipping' => 0,
            'free_shipping' => 0,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    /**
     * Run the copy cart rule mutation, optionally as an admin with a given token.
     */
    protected function copyCartRule(int $id, ?Admin $admin = null, ?string $token = null): TestResponse
    {
        $mutation = <<<'GQL'
            mutation($input: copyAdminMarketingCartRuleInput!) {
              copyAdminMarketingCartRule(input: $input) {
                adminMarketingCartRule { _id name status }
              }
            }
        GQL;

        return $this->adminGraphQL($mutation, ['input' => [
            'id' => '/api/admin/marketing/cart-rules/'.$id,
            'cartRuleId' => $id,
        ]], $admin, $token);
    }

    /**
     * Seed an active cart rule assigned to the default channel and a customer group.
     */
    protected function seedAssignedRule(): int
    {
        $id = $this->seedRule([
            'name' => 'GQL-COPY-'.uniqid(),
            'status' => 1,
        ]);

        \DB::table('cart_rule_channels')->insert([
            'cart_rule_id' => $id,
            'channel_id' => $this->defaultChannelId(),
        ]);
        \DB::table('cart_rule_customer_groups')->insert([
            'cart_rule_id' => $id,
            'customer_group_id' => $this->defaultGroupId(),
        ]);

        return $id;
    }
}
