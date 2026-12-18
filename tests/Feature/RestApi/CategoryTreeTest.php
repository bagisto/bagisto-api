<?php

namespace Webkul\BagistoApi\Tests\Feature\RestApi;

use Webkul\BagistoApi\Tests\RestApiTestCase;
use Webkul\Category\Models\Category;
use Webkul\Category\Models\CategoryTranslation;

class CategoryTreeTest extends RestApiTestCase
{
    /**
     * The url.
     */
    private string $url = '/api/shop/categories/tree';

    // ============================================================================
    // GET /categories/tree (No ParentId)
    // ============================================================================

    /**
     * Test get tree returns ok.
     */
    public function test_get_tree_returns_ok(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet($this->url);

        $response->assertOk();
    }

    /**
     * Test get tree returns array.
     */
    public function test_get_tree_returns_array(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet($this->url);

        $response->assertOk();
        expect($response->json())->toBeArray();
    }

    /**
     * Test get tree returns non empty list.
     */
    public function test_get_tree_returns_non_empty_list(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet($this->url);

        $response->assertOk();
        expect(count($response->json()))->toBeGreaterThan(0);
    }

    /**
     * Test get tree is not paginated.
     */
    public function test_get_tree_is_not_paginated(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet($this->url);

        $response->assertOk();
        $body = $response->json();
        expect(is_array($body))->toBeTrue();
        expect(array_key_exists('hydra:member', $body))->toBeFalse();
    }

    /**
     * Test tree items have expected fields.
     */
    public function test_tree_items_have_expected_fields(): void
    {
        $this->seedRequiredData();

        $first = $this->publicGet($this->url)->json(0);

        expect($first)->toHaveKey('id');
        expect($first)->toHaveKey('position');
        expect($first)->toHaveKey('status');
        expect($first)->toHaveKey('displayMode');
        expect($first)->toHaveKey('createdAt');
        expect($first)->toHaveKey('updatedAt');
        expect($first)->toHaveKey('children');
    }

    /**
     * Test tree items include translation.
     */
    public function test_tree_items_include_translation(): void
    {
        $this->seedRequiredData();
        $root = $this->createCategory(['parent_id' => null], [
            'name' => 'Root With Translation',
            'slug' => 'root-with-translation',
        ]);

        core()->getCurrentChannel()->forceFill(['root_category_id' => $root->id])->save();

        $tree = $this->publicGet($this->url)->json();
        $found = collect($tree)->firstWhere('id', $root->id);

        expect($found)->not()->toBeNull();
        expect($found)->toHaveKey('translation');
        expect($found['translation'])->toHaveKey('name');
        expect($found['translation'])->toHaveKey('slug');
        expect($found['translation'])->toHaveKey('urlPath');
    }

    /**
     * Test tree items children is array.
     */
    public function test_tree_items_children_is_array(): void
    {
        $this->seedRequiredData();

        $first = $this->publicGet($this->url)->json(0);

        expect($first['children'])->toBeArray();
    }

    /**
     * Test tree items id is integer.
     */
    public function test_tree_items_id_is_integer(): void
    {
        $this->seedRequiredData();

        $first = $this->publicGet($this->url)->json(0);

        expect($first['id'])->toBeInt();
    }

    /**
     * Test tree children are nested.
     */
    public function test_tree_children_are_nested(): void
    {
        $this->seedRequiredData();

        $tree = $this->publicGet($this->url)->json();

        if (
            ! is_array($tree)
            || empty($tree)
        ) {
            $this->markTestSkipped('Category tree is empty. seedRequiredData must run first.');
        }

        $parentId = $tree[0]['id'];

        $child = $this->createCategory();
        $child->appendToNode(Category::find($parentId))->save();

        $tree = $this->publicGet($this->url)->json();
        $parentNode = collect($tree)->firstWhere('id', $parentId);

        expect($parentNode)->not()->toBeNull();

        $childIds = array_column($parentNode['children'], 'id');
        expect(in_array($child->id, $childIds))->toBeTrue();
    }

    // ============================================================================
    // GET /categories/tree?parentId={id}
    // ============================================================================

    /**
     * Test get tree with parent id returns ok.
     */
    public function test_get_tree_with_parent_id_returns_ok(): void
    {
        $this->seedRequiredData();
        $rootId = $this->rootCategoryId();

        $response = $this->publicGet($this->url.'?parentId='.$rootId);

        $response->assertOk();
    }

    /**
     * Test get tree with parent id returns children.
     */
    public function test_get_tree_with_parent_id_returns_children(): void
    {
        $this->seedRequiredData();
        $rootId = $this->rootCategoryId();
        $child = $this->createChildCategory($rootId);

        $tree = $this->publicGet($this->url.'?parentId='.$rootId)->json();

        $childIds = array_column($tree, 'id');
        expect(in_array($child->id, $childIds))->toBeTrue();
    }

    /**
     * Test get tree with parent id excludes parent itself.
     */
    public function test_get_tree_with_parent_id_excludes_parent_itself(): void
    {
        $this->seedRequiredData();
        $rootId = $this->rootCategoryId();

        $tree = $this->publicGet($this->url.'?parentId='.$rootId)->json();

        $ids = array_column($tree, 'id');
        expect(in_array($rootId, $ids))->toBeFalse();
    }

    /**
     * Test get tree with parent id nests grandchildren.
     */
    public function test_get_tree_with_parent_id_nests_grandchildren(): void
    {
        $this->seedRequiredData();
        $rootId = $this->rootCategoryId();
        $child = $this->createChildCategory($rootId);
        $grand = $this->createChildCategory($child->id);

        $tree = $this->publicGet($this->url.'?parentId='.$rootId)->json();

        $childInTree = collect($tree)->firstWhere('id', $child->id);
        expect($childInTree)->not()->toBeNull();

        $grandIds = array_column($childInTree['children'], 'id');
        expect(in_array($grand->id, $grandIds))->toBeTrue();
    }

    /**
     * Test get tree with nonexistent parent id returns empty.
     */
    public function test_get_tree_with_nonexistent_parent_id_returns_empty(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet($this->url.'?parentId=999999');

        $response->assertOk();
        expect($response->json())->toBe([]);
    }

    /**
     * Test get tree with parent id omits inactive children.
     */
    public function test_get_tree_with_parent_id_omits_inactive_children(): void
    {
        $this->seedRequiredData();
        $rootId = $this->rootCategoryId();
        $inactive = $this->createChildCategory($rootId, ['status' => 0]);

        $tree = $this->publicGet($this->url.'?parentId='.$rootId)->json();

        $ids = array_column($tree, 'id');
        expect(in_array($inactive->id, $ids))->toBeFalse();
    }

    /**
     * Test get tree with parent id children have translation.
     */
    public function test_get_tree_with_parent_id_children_have_translation(): void
    {
        $this->seedRequiredData();
        $rootId = $this->rootCategoryId();
        $child = $this->createChildCategory($rootId);

        $tree = $this->publicGet($this->url.'?parentId='.$rootId)->json();
        $inTree = collect($tree)->firstWhere('id', $child->id);

        expect($inTree)->not()->toBeNull();
        expect($inTree)->toHaveKey('translation');
        expect($inTree['translation'])->toHaveKey('name');
        expect($inTree['translation'])->toHaveKey('slug');
    }

    // ============================================================================
    // Depth Parameter
    // ============================================================================

    /**
     * Test depth one produces empty children.
     */
    public function test_depth_one_produces_empty_children(): void
    {
        $this->seedRequiredData();
        $rootId = $this->rootCategoryId();
        $child = $this->createChildCategory($rootId);
        $this->createChildCategory($child->id);

        $tree = $this->publicGet($this->url.'?parentId='.$rootId.'&depth=1')->json();
        $childInTree = collect($tree)->firstWhere('id', $child->id);

        expect($childInTree)->not()->toBeNull();
        expect($childInTree['children'])->toBe([]);
    }

    /**
     * Test depth two shows grandchildren.
     */
    public function test_depth_two_shows_grandchildren(): void
    {
        $this->seedRequiredData();
        $rootId = $this->rootCategoryId();
        $child = $this->createChildCategory($rootId);
        $grand = $this->createChildCategory($child->id);

        $tree = $this->publicGet($this->url.'?parentId='.$rootId.'&depth=2')->json();
        $childInTree = collect($tree)->firstWhere('id', $child->id);

        expect($childInTree)->not()->toBeNull();
        $grandIds = array_column($childInTree['children'], 'id');
        expect(in_array($grand->id, $grandIds))->toBeTrue();
    }

    /**
     * Test default depth is applied when omitted.
     */
    public function test_default_depth_is_applied_when_omitted(): void
    {
        $this->seedRequiredData();

        $response = $this->publicGet($this->url);

        $response->assertOk();
        expect($response->json())->toBeArray();
    }

    /**
     * Test that a category with a null slug serialises: the core url accessor returned a UrlGenerator
     * that made the serializer read the session and fail with a 400, so the provider now uses a string.
     */
    public function test_tree_handles_categories_with_null_slug(): void
    {
        $this->seedRequiredData();
        Category::factory()->create([
            'status' => 1, 'position' => 1, 'parent_id' => null,
        ]);

        $response = $this->publicGet($this->url);

        $response->assertOk();
        foreach ($response->json() as $node) {
            expect($node)->toHaveKey('url');
            expect($node['url'])->toBeString();
        }
    }

    /**
     * Test tree roots are limited to the channel root category.
     */
    public function test_tree_roots_are_limited_to_the_channel_root_category(): void
    {
        $this->seedRequiredData();

        $channelRootId = (int) core()->getCurrentChannel()->root_category_id;

        $otherRoot = $this->createCategory();
        $otherRoot->saveAsRoot();

        $ids = array_column($this->publicGet($this->url)->json(), 'id');

        expect($ids)->toBe([$channelRootId]);
        expect($ids)->not->toContain($otherRoot->id);
    }

    /**
     * Test depth is clamped to a valid range.
     */
    public function test_depth_is_clamped_to_a_valid_range(): void
    {
        $this->seedRequiredData();

        $zero = $this->publicGet($this->url.'?depth=0');
        $huge = $this->publicGet($this->url.'?depth=1000');

        $zero->assertOk();
        $huge->assertOk();
        expect($zero->json())->not->toBeEmpty();
        expect($huge->json())->not->toBeEmpty();
    }

    /**
     * Create category.
     */
    private function createCategory(array $categoryAttrs = [], array $translationAttrs = []): Category
    {
        $category = Category::factory()->create(array_merge([
            'status' => 1,
            'position' => 1,
        ], $categoryAttrs));

        CategoryTranslation::factory()->create(array_merge([
            'category_id' => $category->id,
            'locale' => 'en',
            'name' => 'Category '.$category->id,
            'slug' => 'category-'.$category->id,
        ], $translationAttrs));

        return $category->fresh();
    }

    /**
     * Create child category.
     */
    private function createChildCategory(int $parentId, array $attrs = []): Category
    {
        return $this->createCategory(array_merge(['parent_id' => $parentId], $attrs));
    }

    /**
     * Root category id.
     */
    private function rootCategoryId(): int
    {
        $id = Category::query()->whereNull('parent_id')->orderBy('id')->value('id');

        if (! $id) {
            $this->markTestSkipped('No root categories found. seedRequiredData must run first.');
        }

        return (int) $id;
    }
}
