<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\PermissionFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Permission\StorePermissionRequest;
use App\Http\Requests\Permission\UpdatePermissionRequest;
use App\Http\Resources\PermissionResource;
use App\Services\PermissionService;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Permission;

class PermissionController extends ApiController
{
    public function __construct(
        protected PermissionService $permissionService
    ) {}

    /**
     * Display a listing of permissions.
     */
    public function index(PermissionFilter $filter): JsonResponse
    {
        try {

            $permissions = $this->permissionService->paginate($filter);

            return $this->paginatedResponse(
                PermissionResource::collection($permissions),
                $permissions,
                'Permissions fetched successfully'
            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Store a newly created permission.
     */
    public function store(StorePermissionRequest $request): JsonResponse
    {
        try {

            $permission = $this->permissionService->store(
                $request->validated()
            );

            return $this->successResponse(
                new PermissionResource($permission),
                'Permission created successfully',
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
     * Display the specified permission.
     */
    public function show(Permission $permission): JsonResponse
    {
        try {

            return $this->successResponse(
                new PermissionResource($permission),
                'Permission fetched successfully'
            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Update the specified permission.
     */
    public function update(
        UpdatePermissionRequest $request,
        Permission $permission
    ): JsonResponse {

        try {

            $permission = $this->permissionService->update(
                $permission,
                $request->validated()
            );

            return $this->successResponse(
                new PermissionResource($permission),
                'Permission updated successfully'
            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Remove the specified permission.
     */
    public function destroy(Permission $permission): JsonResponse
    {
        try {

            $this->permissionService->destroy($permission);

            return $this->successResponse(
                null,
                'Permission deleted successfully'
            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $e->getMessage(),
                500
            );
        }
    }
}