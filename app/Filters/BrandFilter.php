<?php

namespace App\Filters;

use App\Filters\QueryFilter;

class BrandFilter extends QueryFilter
{
    public function search($value)
    {
        $this->builder->where(
            'name',
            'like',
            "%{$value}%"
        );
    }

    public function status($value)
    {
        $this->builder->where(
            'status',
            $value
        );
    }
}