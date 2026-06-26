<?php

namespace App\Services;

use App\Filters\BrandFilter;
use App\Models\Brand;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandService
{
    public function paginate(BrandFilter $filter)
    {
        return $filter
            ->apply(Brand::query())
            ->latest()
            ->paginate(12);
    }

    public function store(array $data): Brand
    {
        return DB::transaction(function () use ($data) {

            return Brand::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? true,
            ]);
        });
    }

    public function update(
        Brand $brand,
        array $data
    ): Brand {

        return DB::transaction(function () use ($brand, $data) {

            $brand->update([
                'name' => $data['name'] ?? $brand->name,

                'slug' => isset($data['name'])
                    ? Str::slug($data['name'])
                    : $brand->slug,

                'description' => $data['description']
                    ?? $brand->description,

                'status' => $data['status']
                    ?? $brand->status,
            ]);

            return $brand;
        });
    }

    public function delete(Brand $brand): bool
    {
        return $brand->delete();
    }
}