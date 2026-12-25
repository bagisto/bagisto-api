<?php

namespace Webkul\BagistoApi\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Webkul\Core\Rules\Slug;
use Webkul\Product\Helpers\ProductType;

class ProductFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules.
     */
    public function rules(): array
    {
        $productTypes = implode(',', array_keys(config('product_types', [])));

        return [
            'type' => 'required|in:'.$productTypes,
            'attributeFamily' => 'required|exists:attribute_families,id',
            'sku' => ['required', 'unique:products,sku', new Slug],
            'name' => 'required|string',
            'description' => 'nullable|string',
            'shortDescription' => 'nullable|string',
            'status' => 'nullable|boolean',
            'new' => 'nullable|boolean',
            'featured' => 'nullable|boolean',
            'price' => 'nullable|numeric',
            'special_price' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'cost' => 'nullable|numeric',
            'length' => 'nullable|numeric',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'color' => 'nullable',
            'size' => 'nullable',
            'brand' => 'nullable',
            'super_attributes' => 'array|min:1',
            'super_attributes.*' => 'array|min:1',
        ];
    }

    /**
     * Messages.
     */
    public function messages(): array
    {
        return [
            'attributeFamily.required' => trans('bagistoapi::app.admin.product.create.attribute-family-required'),
            'attributeFamily.exists' => trans('bagistoapi::app.admin.product.create.attribute-family-not-found'),
            'sku.required' => trans('bagistoapi::app.admin.product.create.sku-required'),
            'sku.unique' => trans('bagistoapi::app.admin.product.create.sku-unique'),
            'super_attributes.array' => trans('bagistoapi::app.admin.product.create.super-attributes-invalid'),
            'super_attributes.min' => trans('bagistoapi::app.admin.product.create.super-attributes-invalid'),
            'super_attributes.*.array' => trans('bagistoapi::app.admin.product.create.super-attributes-invalid'),
            'super_attributes.*.min' => trans('bagistoapi::app.admin.product.create.super-attributes-invalid'),
        ];
    }

    /**
     * Validated.
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        if (
            ProductType::hasVariants($this->input('type'))
            && ! $this->has('super_attributes')
        ) {
            throw new ValidationException(
                \Illuminate\Support\Facades\Validator::make(
                    $this->all(),
                    ['super_attributes' => 'required'],
                    ['super_attributes.required' => trans('bagistoapi::app.admin.product.create.super-attributes-required')]
                )
            );
        }

        return $validated;
    }

    /**
     * Failed validation.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new ValidationException($validator);
    }
}
