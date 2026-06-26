<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\CategoryFilter;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;

class CategoryController extends ApiController
{
    public function __construct(
        protected CategoryService $categoryService,
    ) {}
    
    /**
     * Display a listing of the resource.
     */
    public function index( CategoryFilter $filter ): JsonResponse 
    {
        try {
            $categories = $this->categoryService->paginate($filter);

            return $this->paginatedResponse(
                CategoryResource::collection($categories ),
                $categories,
                'Categories fetched successfully'
            );
        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store( StoreCategoryRequest $request ): JsonResponse {

        try {
            $category = $this->categoryService->store( $request->validated() );

            return $this->successResponse(
                new CategoryResource($category),
                'Category created successfully',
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
     * Display the specified resource.
     */
    public function show( Category $category ): JsonResponse {

        try {
            return $this->successResponse(
                new CategoryResource($category),
                'Category fetched successfully'
            );
        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( UpdateCategoryRequest $request, Category $category ): JsonResponse 
    {
        try {
            $category = $this->categoryService
                ->update(
                    $category,
                    $request->validated()
                );

            return $this->successResponse(
                new CategoryResource($category),
                'Category updated successfully'
            );
        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Category $category ): JsonResponse 
    {
        try {
            $this->categoryService->delete( $category );

            return $this->successResponse(
                null,
                'Category deleted successfully'
            );
        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }
}
