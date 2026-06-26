<?php

namespace App\Http\Controllers\Api\V1;


use App\Filters\BrandFilter;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use App\Services\BrandService;
use Illuminate\Http\JsonResponse;

class BrandController extends ApiController
{
    public function __construct(
        protected BrandService $brandService
    ) {}

    /**
     * Display a listing of brands.
     */
    public function index( BrandFilter $filter ): JsonResponse {

        $brands = $this->brandService
            ->paginate($filter);

        return $this->paginatedResponse(
            BrandResource::collection($brands),
            $brands,
            'Brands fetched successfully'
        );
    }

     /**
     * Store a newly created brand.
     */
    public function store( StoreBrandRequest $request ): JsonResponse {

        $brand = $this->brandService
            ->store($request->validated());

        return $this->successResponse(
            new BrandResource($brand),
            'Brand created successfully',
            201
        );
    }

    /**
     * Display the specified brand.
     */
    public function show( Brand $brand ): JsonResponse {

        return $this->successResponse(
            new BrandResource($brand),
            'Brand fetched successfully'
        );
    }

    /**
     * Update the specified brand.
     */
    public function update( UpdateBrandRequest $request, Brand $brand ): JsonResponse {

        $brand = $this->brandService
            ->update(
                $brand,
                $request->validated()
            );

        return $this->successResponse(
            new BrandResource($brand),
            'Brand updated successfully'
        );
    }

    /**
     * Remove the specified brand.
     */
    public function destroy( Brand $brand ): JsonResponse {

        $this->brandService
            ->delete($brand);

        return $this->successResponse(
            null,
            'Brand deleted successfully'
        );
    }
}