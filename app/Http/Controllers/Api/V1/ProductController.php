<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\ProductFilter;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends ApiController
{
    public function __construct(
        protected ProductService $productService
    ) {}

    /**
     * Display a listing of products.
     */
    public function index(ProductFilter $filter): JsonResponse
    {
        try {

            $products = $this->productService->paginate($filter);

            return $this->paginatedResponse(
                ProductResource::collection($products),
                $products,
                'Products fetched successfully'
            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Store a newly created product.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        try {

            $product = $this->productService->store(
                $request->validated()
            );

            return $this->successResponse(

                new ProductResource(
                    $product->load([
                        'category',
                        'brand',
                        'images',
                        'specifications',
                        'attributeValues.attribute',
                    ])
                ),

                'Product created successfully',
                201
            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product): JsonResponse
    {
        try {

            $product->load([
                'category',
                'brand',
                'images',
                'specifications',
                'attributeValues.attribute',
            ]);

            return $this->successResponse(

                new ProductResource($product),

                'Product fetched successfully'

            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Update the specified product.
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ): JsonResponse {

        try {

            $product = $this->productService->update(
                $product,
                $request->validated()
            );

            return $this->successResponse(

                new ProductResource(
                    $product->load([
                        'category',
                        'brand',
                        'images',
                        'specifications',
                        'attributeValues.attribute',
                    ])
                ),

                'Product updated successfully'

            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product): JsonResponse
    {
        try {

            $this->productService->destroy($product);

            return $this->successResponse(
                null,
                'Product deleted successfully'
            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }
}