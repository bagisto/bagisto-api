<?php

namespace Webkul\BagistoApi\Admin\State;

use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GraphQl\Mutation as GraphQlMutation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Validator;
use Webkul\BagistoApi\Admin\Dto\AdminCatalogProductCustomerGroupPriceCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminCatalogProductCustomerGroupPriceUpdateInput;
use Webkul\BagistoApi\Admin\Helper\AdminAuthHelper;
use Webkul\BagistoApi\Admin\Models\AdminCatalogProductCustomerGroupPrice;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\Customer\Models\CustomerGroup;
use Webkul\Product\Models\Product;
use Webkul\Product\Models\ProductCustomerGroupPrice;

class AdminCatalogProductCustomerGroupPriceProcessor implements ProcessorInterface
{
    /**
     * Process.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        $admin = AdminAuthHelper::resolveAdmin();
        if (! $admin) {
            throw new AuthenticationException(__('bagistoapi::app.admin.profile.unauthenticated'));
        }

        $this->assertPermission($admin, 'catalog.products.edit');

        $productId = $this->resolveProductId($uriVariables, $context, $data);
        $product = $productId > 0 ? Product::find($productId) : null;
        if (! $product) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.product.not-found'));
        }

        if ($operation instanceof Put) {
            return $this->handleUpdate($product, $this->resolveRowId($uriVariables, $context, $data), $this->resolveInput($data, $context));
        }

        if ($operation instanceof Delete) {
            return $this->handleDelete($product, $this->resolveRowId($uriVariables, $context, $data));
        }

        if (
            $operation instanceof GraphQlMutation
            && $operation->getName() === 'delete'
        ) {
            return $this->handleDelete($product, $this->resolveRowId($uriVariables, $context, $data), true);
        }

        if ($operation instanceof Post) {
            return $this->handleCreate($product, $this->resolveInput($data, $context));
        }

        if ($operation instanceof GraphQlMutation) {
            $name = $operation->getName();

            if ($name === 'create') {
                return $this->handleCreate($product, $this->resolveInput($data, $context));
            }

            if ($name === 'update') {
                return $this->handleUpdate($product, $this->resolveRowId($uriVariables, $context, $data), $this->resolveInput($data, $context));
            }
        }

        return null;
    }

    /**
     * Handle create.
     */
    protected function handleCreate(Product $product, array $input): AdminCatalogProductCustomerGroupPrice
    {
        $this->validateInput($input, false);
        $this->assertCustomerGroupExists($input['customer_group_id'] ?? null);
        $this->assertUniqueQtyGroup($product->id, (int) $input['qty'], $input['customer_group_id'] ?? null, null);

        Event::dispatch('catalog.product.update.before', $product->id);

        $row = new ProductCustomerGroupPrice;
        $row->product_id = $product->id;
        $row->qty = (int) $input['qty'];
        $row->value_type = $input['value_type'];
        $row->value = (float) $input['value'];
        $row->customer_group_id = $input['customer_group_id'] ?? null;
        $row->unique_id = $this->computeUniqueId($product->id, (int) $input['qty'], $row->customer_group_id);
        $row->save();

        Event::dispatch('catalog.product.update.after', $product);

        return $this->toDto($row);
    }

    /**
     * Handle update.
     */
    protected function handleUpdate(Product $product, int $rowId, array $input): AdminCatalogProductCustomerGroupPrice
    {
        $row = ProductCustomerGroupPrice::find($rowId);
        if (
            ! $row
            || (int) $row->product_id !== (int) $product->id
        ) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.product.customer-group-price.not-found'));
        }

        $this->validateInput($input, true);

        if (array_key_exists('customer_group_id', $input)) {
            $this->assertCustomerGroupExists($input['customer_group_id']);
        }

        $newQty = array_key_exists('qty', $input) ? (int) $input['qty'] : (int) $row->qty;
        $newGroup = array_key_exists('customer_group_id', $input) ? $input['customer_group_id'] : $row->customer_group_id;

        $this->assertUniqueQtyGroup($product->id, $newQty, $newGroup, (int) $row->id);

        Event::dispatch('catalog.product.update.before', $product->id);

        if (array_key_exists('qty', $input)) {
            $row->qty = $newQty;
        }
        if (array_key_exists('value_type', $input)) {
            $row->value_type = $input['value_type'];
        }
        if (array_key_exists('value', $input)) {
            $row->value = (float) $input['value'];
        }
        if (array_key_exists('customer_group_id', $input)) {
            $row->customer_group_id = $newGroup;
        }
        $row->unique_id = $this->computeUniqueId($product->id, (int) $row->qty, $row->customer_group_id);
        $row->save();

        Event::dispatch('catalog.product.update.after', $product);

        return $this->toDto($row->fresh());
    }

    /**
     * Handle delete.
     */
    protected function handleDelete(Product $product, int $rowId, bool $asResource = false): array|AdminCatalogProductCustomerGroupPrice
    {
        $row = ProductCustomerGroupPrice::find($rowId);
        if (
            ! $row
            || (int) $row->product_id !== (int) $product->id
        ) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.product.customer-group-price.not-found'));
        }

        $snapshot = $asResource ? $this->toDto($row) : null;

        Event::dispatch('catalog.product.update.before', $product->id);

        $row->delete();

        Event::dispatch('catalog.product.update.after', $product);

        if ($snapshot !== null) {
            return $snapshot;
        }

        return ['message' => __('bagistoapi::app.admin.product.customer-group-price.deleted')];
    }

    /**
     * Validate input.
     */
    protected function validateInput(array $input, bool $forUpdate): void
    {
        $rules = [
            'qty' => ($forUpdate ? 'sometimes|' : '').'required|integer|min:1',
            'value_type' => ($forUpdate ? 'sometimes|' : '').'required|in:fixed,discount',
            'value' => ($forUpdate ? 'sometimes|' : '').'required|numeric|min:0',
        ];

        $messages = [
            'qty.required' => __('bagistoapi::app.admin.product.customer-group-price.qty-required'),
            'qty.integer' => __('bagistoapi::app.admin.product.customer-group-price.qty-invalid'),
            'qty.min' => __('bagistoapi::app.admin.product.customer-group-price.qty-invalid'),
            'value_type.required' => __('bagistoapi::app.admin.product.customer-group-price.value-type-required'),
            'value_type.in' => __('bagistoapi::app.admin.product.customer-group-price.value-type-invalid'),
            'value.required' => __('bagistoapi::app.admin.product.customer-group-price.value-required'),
            'value.numeric' => __('bagistoapi::app.admin.product.customer-group-price.value-invalid'),
            'value.min' => __('bagistoapi::app.admin.product.customer-group-price.value-invalid'),
        ];

        $value = Validator::make($input, $rules, $messages);

        if ($value->fails()) {
            throw new InvalidInputException($value->errors()->first(), 422);
        }
    }

    /**
     * Assert customer group exists.
     */
    protected function assertCustomerGroupExists(mixed $groupId): void
    {
        if (
            $groupId === null
            || $groupId === ''
        ) {
            return;
        }

        if (! CustomerGroup::where('id', (int) $groupId)->exists()) {
            throw new InvalidInputException(
                __('bagistoapi::app.admin.product.customer-group-price.customer-group-not-found'),
                422,
            );
        }
    }

    /**
     * Assert unique qty group.
     */
    protected function assertUniqueQtyGroup(int $productId, int $qty, mixed $groupId, ?int $ignoreRowId): void
    {
        $query = ProductCustomerGroupPrice::query()
            ->where('product_id', $productId)
            ->where('qty', $qty);

        if (
            $groupId === null
            || $groupId === ''
        ) {
            $query->whereNull('customer_group_id');
        } else {
            $query->where('customer_group_id', (int) $groupId);
        }

        if ($ignoreRowId !== null) {
            $query->where('id', '!=', $ignoreRowId);
        }

        if ($query->exists()) {
            throw new InvalidInputException(
                __('bagistoapi::app.admin.product.customer-group-price.duplicate-qty-group'),
                422,
            );
        }
    }

    /**
     * Compute unique id.
     */
    protected function computeUniqueId(int $productId, int $qty, mixed $groupId): string
    {
        return implode('|', array_filter([
            (string) $qty,
            (string) $productId,
            $groupId === null || $groupId === '' ? null : (string) $groupId,
        ]));
    }

    /**
     * Assert permission.
     */
    protected function assertPermission(object $admin, string $permission): void
    {
        $role = $admin->role ?? null;
        if (! $role) {
            throw new AuthorizationException(__('bagistoapi::app.admin.product.customer-group-price.no-permission'));
        }

        if (($role->permission_type ?? null) === 'all') {
            return;
        }

        $perms = $role->permissions ?? [];
        if (is_string($perms)) {
            $perms = array_map('trim', explode(',', $perms));
        }
        if (! is_array($perms)) {
            $perms = [];
        }

        if (
            ! in_array($permission, $perms, true)
            && ! in_array('*', $perms, true)
        ) {
            throw new AuthorizationException(__('bagistoapi::app.admin.product.customer-group-price.no-permission'));
        }
    }

    /**
     * Resolve product id.
     */
    protected function resolveProductId(array $uriVariables, array $context, mixed $data): int
    {
        $raw = $uriVariables['product_id']
            ?? $context['args']['input']['productId']
            ?? $context['args']['productId']
            ?? null;

        if (
            $raw === null
            && (
                $data instanceof AdminCatalogProductCustomerGroupPriceCreateInput
                || $data instanceof AdminCatalogProductCustomerGroupPriceUpdateInput
            )
        ) {
            $raw = $data->productId;
        }

        $raw = $raw ?? request()->route('product_id') ?? request()->input('productId') ?? 0;

        return (int) $raw;
    }

    /**
     * Resolve row id.
     */
    protected function resolveRowId(array $uriVariables, array $context, mixed $data): int
    {
        $raw = $uriVariables['id']
            ?? $context['args']['input']['id']
            ?? $context['args']['id']
            ?? null;

        if (
            $raw === null
            && $data instanceof AdminCatalogProductCustomerGroupPriceUpdateInput
        ) {
            $raw = $data->id;
        }

        $raw = $raw ?? request()->route('id') ?? 0;

        if (
            is_string($raw)
            && ! ctype_digit($raw)
        ) {
            $raw = basename($raw);
        }

        return (int) $raw;
    }

    /**
     * Resolve input.
     */
    protected function resolveInput(mixed $data, array $context): array
    {
        $args = $context['args']['input'] ?? null;
        if (
            is_array($args)
            && ! empty($args)
        ) {
            unset($args['productId'], $args['id']);

            if (array_key_exists('customerGroupId', $args)) {
                $args['customer_group_id'] = $args['customerGroupId'];
                unset($args['customerGroupId']);
            }
            if (array_key_exists('valueType', $args)) {
                $args['value_type'] = $args['valueType'];
                unset($args['valueType']);
            }

            return $args;
        }

        $body = request()->except(['_method', '_token']);

        if (array_key_exists('customerGroupId', $body)) {
            $body['customer_group_id'] = $body['customerGroupId'];
            unset($body['customerGroupId']);
        }
        if (array_key_exists('valueType', $body)) {
            $body['value_type'] = $body['valueType'];
            unset($body['valueType']);
        }

        return $body;
    }

    /**
     * To dto.
     */
    protected function toDto(ProductCustomerGroupPrice $row): AdminCatalogProductCustomerGroupPrice
    {
        $row->loadMissing('customer_group');

        $dto = new AdminCatalogProductCustomerGroupPrice;
        $dto->id = (int) $row->id;
        $dto->productId = (int) $row->product_id;
        $dto->qty = (int) $row->qty;
        $dto->valueType = (string) $row->value_type;
        $dto->value = $row->value !== null ? (float) $row->value : null;
        $dto->customerGroupId = $row->customer_group_id !== null ? (int) $row->customer_group_id : null;
        $dto->customerGroupName = $row->customer_group?->name;

        return $dto;
    }
}
