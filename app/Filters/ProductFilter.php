<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends QueryFilter
{
    /**
     * Search by title or SKU
     *
     * ?search=iphone
     */
    public function search($value): Builder
    {
        return $this->builder->where(function ($query) use ($value) {

            $query->where('title', 'like', "%{$value}%")
                  ->orWhere('sku', 'like', "%{$value}%");

        });
    }

    /**
     * Category
     *
     * ?category=1
     * ?category[]=1&category[]=2
     */
    public function category($value): Builder
    {
        return is_array($value)
            ? $this->builder->whereIn('category_id', $value)
            : $this->builder->where('category_id', $value);
    }

    /**
     * Brand
     *
     * ?brand=1
     * ?brand[]=1&brand[]=2
     */
    public function brand($value): Builder
    {
        return is_array($value)
            ? $this->builder->whereIn('brand_id', $value)
            : $this->builder->where('brand_id', $value);
    }

    /**
     * Minimum Price
     *
     * ?min_price=100
     */
    public function min_price($value): Builder
    {
        return $this->builder->where('price', '>=', $value);
    }

    /**
     * Maximum Price
     *
     * ?max_price=500
     */
    public function max_price($value): Builder
    {
        return $this->builder->where('price', '<=', $value);
    }

    /**
     * Featured
     *
     * ?featured=1
     */
    public function featured($value): Builder
    {
        return $this->builder->where('is_featured', (bool) $value);
    }

    /**
     * Status
     *
     * ?status=1
     */
    public function status($value): Builder
    {
        return $this->builder->where('status', (bool) $value);
    }

    /**
     * In Stock
     *
     * ?in_stock=1
     */
    public function in_stock($value): Builder
    {
        if (!$value) {
            return $this->builder;
        }

        return $this->builder->where('stock', '>', 0);
    }

    /**
     * Attribute Values
     *
     * ?attributes[]=2&attributes[]=5
     */
    public function attributes($values): Builder
    {
        return $this->builder->whereHas('attributeValues', function ($query) use ($values) {

            $query->whereIn('attribute_values.id', (array) $values);

        });
    }

    /**
     * Sort Products
     *
     * ?sort=latest
     * ?sort=oldest
     * ?sort=price_low
     * ?sort=price_high
     * ?sort=name
     */
    public function sort($value): Builder
    {
        return match ($value) {

            'latest'      => $this->builder->latest(),

            'oldest'      => $this->builder->oldest(),

            'price_low'   => $this->builder->orderBy('price'),

            'price_high'  => $this->builder->orderByDesc('price'),

            'name'        => $this->builder->orderBy('title'),

            default       => $this->builder->latest(),
        };
    }
}