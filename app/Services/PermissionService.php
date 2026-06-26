<?php

namespace App\Services;

use App\Filters\PermissionFilter;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class PermissionService
{
    /**
     * Permission List
     */
    public function paginate(
        PermissionFilter $filter
    ): LengthAwarePaginator {

        $query = Permission::query();

        return $filter
            ->apply($query)
            ->latest()
            ->paginate(
                request('per_page', 10)
            );
    }

    /**
     * Create Permission
     */
    public function store(array $data): Permission
    {
        return DB::transaction(function () use ($data) {

            return Permission::create([
                'name'       => $data['name'],
                'guard_name' => $data['guard_name'] ?? 'sanctum',
            ]);

        });
    }

    /**
     * Update Permission
     */
    public function update(
        Permission $permission,
        array $data
    ): Permission {

        return DB::transaction(function () use ($permission, $data) {

            $permission->update([
                'name'       => $data['name'] ?? $permission->name,
                'guard_name' => $data['guard_name'] ?? $permission->guard_name,
            ]);

            return $permission->fresh();

        });
    }

    /**
     * Delete Permission
     */
    public function destroy(Permission $permission): bool
    {
        return DB::transaction(function () use ($permission) {

            return $permission->delete();

        });
    }
}