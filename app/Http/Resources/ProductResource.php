<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [

            'id'                => $this->id,
            'title'             => $this->title,
            'slug'              => $this->slug,
            'sku'               => $this->sku,

            'short_description' => $this->short_description,
            'description'       => $this->description,

            'thumbnail'         => $this->thumbnail
                ? asset('storage/' . $this->thumbnail)
                : null,

            'price'             => (float) $this->price,
            'sale_price'        => $this->sale_price
                ? (float) $this->sale_price
                : null,

            'final_price'       => (float) $this->final_price,

            'is_on_sale'        => $this->is_on_sale,

            'stock'             => $this->stock,

            'is_featured'       => $this->is_featured,

            'status'            => $this->status,

            /*
            |--------------------------------------------------------------------------
            | Relationships
            |--------------------------------------------------------------------------
            */

            'category' => new CategoryResource(
                $this->whenLoaded('category')
            ),

            'brand' => new BrandResource(
                $this->whenLoaded('brand')
            ),

            'images' => ProductImageResource::collection(
                $this->whenLoaded('images')
            ),

            'specifications' => ProductSpecificationResource::collection(
                $this->whenLoaded('specifications')
            ),

            'attribute_values' => AttributeValueResource::collection(
                $this->whenLoaded('attributeValues')
            ),

            /*
            |--------------------------------------------------------------------------
            | Audit
            |--------------------------------------------------------------------------
            */

            'created_at' => $this->created_at?->format('d M, Y h:i A'),

            'updated_at' => $this->updated_at?->format('d M, Y h:i A'),
        ];
    }
}