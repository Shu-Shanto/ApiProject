<?php

namespace App\Services;

use App\Actions\Product\CreateProductAction;
use App\Actions\Product\DeleteProductAction;
use App\Actions\Product\UpdateProductAction;
use App\Filters\ProductFilter;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function __construct(
        protected CreateProductAction $createProductAction,
        protected UpdateProductAction $updateProductAction,
        protected DeleteProductAction $deleteProductAction,
    ) {}

    /**
     * Product Relations
     */
    private function relations(): array
    {
        return [
            'category',
            'brand',
            'images',
            'specifications',
            'attributeValues.attribute',
        ];
    }

    /**
     * Product List
     */
    public function paginate(ProductFilter $filter): LengthAwarePaginator
    {
        $query = Product::query()
            ->with($this->relations());

        return $filter
            ->apply($query)
            ->latest()
            ->paginate(
                request('per_page', 12)
            );
    }

    /**
     * Create Product
     */
    public function store(array $data): Product
    {
        return DB::transaction(function () use ($data) {

            $product = $this->createProductAction
                ->execute($data);

            return $product->load(
                $this->relations()
            );
        });
    }

    /**
     * Update Product
     */
    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {

            $product = $this->updateProductAction
                ->execute($product, $data);

            return $product->load(
                $this->relations()
            );
        });
    }

    /**
     * Delete Product
     */
    public function destroy(Product $product): bool
    {
        return DB::transaction(function () use ($product) {

            return $this->deleteProductAction
                ->execute($product);
        });
    }
}