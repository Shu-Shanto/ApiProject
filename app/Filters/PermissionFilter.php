<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class PermissionFilter extends QueryFilter
{
    /**
     * Search by permission name
     */
    public function search(string $value): Builder
    {
        return $this->builder->where(
            'name',
            'like',
            "%{$value}%"
        );
    }

    /**
     * Filter by guard name
     */
    public function guard(string $value): Builder
    {
        return $this->builder->where(
            'guard_name',
            $value
        );
    }

    /**
     * Filter by exact permission name
     */
    public function name(string $value): Builder
    {
        return $this->builder->where(
            'name',
            $value
        );
    }

    /**
     * Sort permissions
     */
    public function sort(string $value): Builder
    {
        return match ($value) {

            'latest' => $this->builder->latest(),

            'oldest' => $this->builder->oldest(),

            'name_asc' => $this->builder->orderBy('name'),

            'name_desc' => $this->builder->orderByDesc('name'),

            default => $this->builder->latest(),
        };
    }
}