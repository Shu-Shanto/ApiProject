<?php

namespace App\Http\Requests\Product;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'             => 'sometimes|string|max:255|unique:products,title,' . $this->product?->id,
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',

            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'price'             => 'sometimes|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'stock'             => 'sometimes|integer|min:0',

            'status'            => 'sometimes|boolean',
            'is_featured'       => 'sometimes|boolean',

            'category_id'       => 'sometimes|exists:categories,id',
            'brand_id'          => 'nullable|exists:brands,id',
        ];
    }
}