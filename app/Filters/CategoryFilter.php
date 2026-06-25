<?php

namespace App\Filters;

use App\Filters\QueryFilter;

class CategoryFilter extends QueryFilter
{
    public function search($value)
    {
        $this->builder->where(function ($query) use ($value) {

            $query->where(
                'name',
                'like',
                "%{$value}%"
            );

        });
    }

    public function status($value)
    {
        $this->builder->where(
            'status',
            $value
        );
    }

    public function parent($value)
    {
        $this->builder->where(
            'parent_id',
            $value
        );
    }
}