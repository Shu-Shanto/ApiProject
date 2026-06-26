<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Product
            |--------------------------------------------------------------------------
            */

            'title' => [
                'required',
                'string',
                'max:255',
                'unique:products,title',
            ],

            'short_description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'sku' => [
                'nullable',
                'string',
                'max:100',
                'unique:products,sku',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'sale_price' => [
                'nullable',
                'numeric',
                'lte:price',
            ],

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],

            'is_featured' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Relations
            |--------------------------------------------------------------------------
            */

            'category_id' => [
                'required',
                Rule::exists('categories', 'id'),
            ],

            'brand_id' => [
                'nullable',
                Rule::exists('brands', 'id'),
            ],

            /*
            |--------------------------------------------------------------------------
            | Thumbnail
            |--------------------------------------------------------------------------
            */

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            /*
            |--------------------------------------------------------------------------
            | Gallery Images
            |--------------------------------------------------------------------------
            */

            'images' => [
                'nullable',
                'array',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            /*
            |--------------------------------------------------------------------------
            | Specifications
            |--------------------------------------------------------------------------
            */

            'specifications' => [
                'nullable',
                'array',
            ],

            'specifications.*.key' => [
                'required_with:specifications',
                'string',
                'max:255',
            ],

            'specifications.*.value' => [
                'required_with:specifications',
                'string',
            ],

            'specifications.*.sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | Attribute Values
            |--------------------------------------------------------------------------
            */

            'attribute_values' => [
                'nullable',
                'array',
            ],

            'attribute_values.*' => [
                Rule::exists('attribute_values', 'id'),
            ],
        ];
    }

    /**
     * Custom Messages
     */
    public function messages(): array
    {
        return [

            'sale_price.lte' =>
                'Sale price cannot be greater than the regular price.',

            'images.*.image' =>
                'Each gallery file must be an image.',

            'attribute_values.*.exists' =>
                'One or more selected attribute values are invalid.',
        ];
    }
}