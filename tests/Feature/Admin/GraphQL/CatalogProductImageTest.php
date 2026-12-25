<?php

namespace Webkul\BagistoApi\Tests\Feature\Admin\GraphQL;

use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Webkul\BagistoApi\Tests\AdminApiTestCase;
use Webkul\Product\Models\ProductImage;
use Webkul\User\Models\Admin;
use Webkul\User\Models\Role;

class CatalogProductImageTest extends AdminApiTestCase
{
    /**
     * Test reorder images happy path updates positions.
     */
    public function test_reorder_images_happy_path_updates_positions(): void
    {
        $admin = $this->createAdmin();
        $product = $this->createBaseProduct('simple');

        $a = $this->seedImage($product->id, 1);
        $b = $this->seedImage($product->id, 2);

        $mutation = <<<'GQL'
            mutation($input: reorderAdminCatalogProductImageInput!) {
              reorderAdminCatalogProductImage(input: $input) {
                adminCatalogProductImage { _id }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'id' => '/api/admin/catalog/product-images/'.$product->id,
                'productId' => $product->id,

                'order' => [
                    [
                        'id' => $a->id,
                        'position' => 7,
                    ], [
                        'id' => $b->id,
                        'position' => 4,
                    ],
                ],
            ],
        ], $admin);

        $response->assertOk();

        expect(ProductImage::find($a->id)->position)->toBe(7);
        expect(ProductImage::find($b->id)->position)->toBe(4);
    }

    /**
     * Test delete image happy path removes row.
     */
    public function test_delete_image_happy_path_removes_row(): void
    {
        $admin = $this->createAdmin();
        $product = $this->createBaseProduct('simple');

        $relPath = 'product/'.$product->id.'/'.uniqid('img_').'.webp';
        Storage::disk('public')->put($relPath, 'fake');

        $image = ProductImage::create([
            'type' => 'images',
            'path' => $relPath,
            'product_id' => $product->id,
            'position' => 1,
        ]);

        $mutation = <<<'GQL'
            mutation($input: deleteAdminCatalogProductImageInput!) {
              deleteAdminCatalogProductImage(input: $input) {
                adminCatalogProductImage { _id }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'id' => '/api/admin/catalog/product-images/'.$image->id,
            ],
        ], $admin);

        $response->assertOk();

        expect(ProductImage::find($image->id))->toBeNull();
    }

    /**
     * Test reorder requires admin token.
     */
    public function test_reorder_requires_admin_token(): void
    {
        $this->seedRequiredData();
        $product = $this->createBaseProduct('simple');
        $image = $this->seedImage($product->id, 1);

        $mutation = <<<'GQL'
            mutation($input: reorderAdminCatalogProductImageInput!) {
              reorderAdminCatalogProductImage(input: $input) {
                adminCatalogProductImage { _id }
              }
            }
        GQL;

        $response = $this->adminGraphQL($mutation, [
            'input' => [
                'id' => '/api/admin/catalog/product-images/'.$product->id,
                'productId' => $product->id,
                'order' => [[
                    'id' => $image->id,
                    'position' => 1,
                ]],
            ],
        ]);

        $response->assertStatus(401);
        expect($response->json('errors'))->not()->toBeNull();
    }

    /**
     * The update mutation writes the image's position and alt text.
     */
    public function test_update_image_mutation_writes_position_and_alt_text(): void
    {
        $admin = $this->createAdmin();
        $product = $this->createBaseProduct('simple');
        $image = $this->seedImage($product->id, 1);

        $response = $this->runUpdate($image, [
            'altText' => 'Front view',
            'position' => 5,
        ], $admin);

        $response->assertOk();

        expect($response->json('errors'))->toBeNull();

        $node = $response->json('data.updateAdminCatalogProductImage.adminCatalogProductImage');

        expect($node['_id'])->toBe($image->id);
        expect($node['position'])->toBe(5);
        expect($node['message'])->toBe(trans('bagistoapi::app.admin.product.image.updated'));

        expect(ProductImage::find($image->id)->position)->toBe(5);

        $this->assertDatabaseHas('product_image_translations', [
            'product_image_id' => $image->id,
            'alt_text' => 'Front view',
        ]);

        expect($node['productId'])->toBe($product->id);
        expect($node['altText'])->toBe('Front view');
    }

    /**
     * The update mutation refuses a request that carries neither alt text nor position.
     */
    public function test_update_image_mutation_requires_alt_text_or_position(): void
    {
        $admin = $this->createAdmin();
        $product = $this->createBaseProduct('simple');
        $image = $this->seedImage($product->id, 3);

        $response = $this->runUpdate($image, [], $admin);

        expect($response->json('errors.0.message'))->toBe(trans('bagistoapi::app.admin.product.image.update-empty'));
        expect(ProductImage::find($image->id)->position)->toBe(3);
    }

    /**
     * The update mutation refuses a request without an admin token.
     */
    public function test_update_image_mutation_requires_admin_token(): void
    {
        $product = $this->createBaseProduct('simple');
        $image = $this->seedImage($product->id, 2);

        $response = $this->runUpdate($image, ['position' => 9]);

        expect($response->getStatusCode() === 401 || $response->json('errors') !== null)->toBeTrue();
        expect(ProductImage::find($image->id)->position)->toBe(2);
    }

    /**
     * The update mutation refuses a role without the product edit permission.
     */
    public function test_update_image_mutation_requires_the_edit_permission(): void
    {
        [$admin, $token] = $this->customRoleAdmin(['catalog', 'catalog.products']);
        $product = $this->createBaseProduct('simple');
        $image = $this->seedImage($product->id, 2);

        $response = $this->runUpdate($image, ['position' => 9], $admin, $token);

        expect($response->json('errors.0.message'))->toBe(trans('bagistoapi::app.admin.product.image.no-permission'));
        expect(ProductImage::find($image->id)->position)->toBe(2);
    }

    /**
     * The create mutation refuses the upload with its unchanged error and stores nothing.
     */
    public function test_create_mutation_refuses_upload_over_graphql(): void
    {
        $admin = $this->createAdmin();
        $product = $this->createBaseProduct('simple');

        $response = $this->runCreate($product->id, $admin);

        $response->assertOk();

        expect($response->json('errors.0.message'))->toBe(trans('bagistoapi::app.admin.product.image.graphql-upload-unsupported'));
        expect(ProductImage::where('product_id', $product->id)->exists())->toBeFalse();
    }

    /**
     * The create mutation refuses a request without an admin token.
     */
    public function test_create_mutation_requires_authentication(): void
    {
        $product = $this->createBaseProduct('simple');

        $response = $this->runCreate($product->id);

        expect($response->getStatusCode() === 401 || $response->json('errors') !== null)->toBeTrue();
        expect(ProductImage::where('product_id', $product->id)->exists())->toBeFalse();
    }

    /**
     * The create mutation refuses a role without the product edit permission.
     */
    public function test_create_mutation_requires_the_edit_permission(): void
    {
        [$admin, $token] = $this->customRoleAdmin(['catalog', 'catalog.products']);
        $product = $this->createBaseProduct('simple');

        $response = $this->runCreate($product->id, $admin, $token);

        expect($response->json('errors.0.message'))->toBe(trans('bagistoapi::app.admin.product.image.no-permission'));
    }

    /**
     * Set up the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /**
     * Seed image.
     */
    protected function seedImage(int $productId, int $position = 1): ProductImage
    {
        return ProductImage::create([
            'type' => 'images',
            'path' => 'product/'.$productId.'/'.uniqid('img_').'.webp',
            'product_id' => $productId,
            'position' => $position,
        ]);
    }

    /**
     * Create an admin whose role holds only the given permissions, with a role-bound token.
     */
    protected function customRoleAdmin(array $permissions = []): array
    {
        $this->seedRequiredData();

        $role = Role::create([
            'name' => 'img-gql-'.uniqid(),
            'description' => 'image-test',
            'permission_type' => 'custom',
            'permissions' => $permissions,
        ]);

        $admin = $this->createAdmin(['role_id' => $role->id]);

        return [$admin, $this->adminAccessToken($admin)];
    }

    /**
     * Run the create (upload placeholder) mutation.
     */
    protected function runCreate(int $productId, ?Admin $admin = null, ?string $token = null): TestResponse
    {
        $mutation = <<<'GQL'
            mutation($input: createAdminCatalogProductImageInput!) {
              createAdminCatalogProductImage(input: $input) {
                adminCatalogProductImage { _id }
              }
            }
        GQL;

        return $this->adminGraphQL($mutation, ['input' => ['productId' => $productId]], $admin, $token);
    }

    /**
     * Run the update mutation for the given image with the given fields.
     */
    protected function runUpdate(ProductImage $image, array $fields, ?Admin $admin = null, ?string $token = null): TestResponse
    {
        $mutation = <<<'GQL'
            mutation($input: updateAdminCatalogProductImageInput!) {
              updateAdminCatalogProductImage(input: $input) {
                adminCatalogProductImage {
                  _id
                  productId
                  position
                  altText
                  message
                }
              }
            }
        GQL;

        return $this->adminGraphQL($mutation, [
            'input' => array_merge([
                'id' => '/api/admin/catalog/product-images/'.$image->id,
                'productId' => $image->product_id,
                'imageId' => $image->id,
            ], $fields),
        ], $admin, $token);
    }
}
