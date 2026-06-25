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
        protected CategoryService $service
    ) {}
    
    /**
     * Display a listing of the resource.
     */
    public function index( CategoryFilter $filter ): JsonResponse {

        $categories = $this->service->paginate($filter);

        return $this->paginatedResponse(
            CategoryResource::collection(
                $categories
            ),
            $categories,
            'Categories fetched successfully'
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store( StoreCategoryRequest $request ): JsonResponse {

        $category = $this->service->store( $request->validated() );

        return $this->successResponse(
            new CategoryResource($category),
            'Category created successfully',
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show( Category $category ): JsonResponse {

        return $this->successResponse(
            new CategoryResource($category),
            'Category fetched successfully'
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( UpdateCategoryRequest $request, Category $category ): JsonResponse {

        $category = $this->service
            ->update(
                $category,
                $request->validated()
            );

        return $this->successResponse(
            new CategoryResource($category),
            'Category updated successfully'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Category $category ): JsonResponse {

        $this->service->delete(
            $category
        );

        return $this->successResponse(
            null,
            'Category deleted successfully'
        );
    }
}
