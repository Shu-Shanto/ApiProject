<?php

namespace App\Services;

use App\Models\Category;
use App\Filters\CategoryFilter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryService
{
    public function paginate(
        CategoryFilter $filter
    ) {
        return $filter
            ->apply(
                Category::query()
            )
            ->latest()
            ->paginate(12);
    }

    public function store(
        array $data
    ): Category {

        return DB::transaction(
            function () use ($data) {

                return Category::create([

                    'name' => $data['name'],

                    'slug' => Str::slug(
                        $data['name']
                    ),

                    'description' => $data['description'] ?? null,

                    'status' => $data['status'] ?? true,

                    'parent_id' => $data['parent_id'] ?? null,
                ]);
            }
        );
    }

    public function update(
        Category $category,
        array $data
    ): Category {

        return DB::transaction(
            function () use ($category, $data) {

                $category->update([

                    'name' => $data['name']
                        ?? $category->name,

                    'slug' => isset($data['name'])
                        ? Str::slug($data['name'])
                        : $category->slug,

                    'description' => $data['description']
                        ?? $category->description,

                    'status' => $data['status']
                        ?? $category->status,

                    'parent_id' => $data['parent_id']
                        ?? $category->parent_id,
                ]);

                return $category;
            }
        );
    }

    public function delete(
        Category $category
    ): bool {

        return DB::transaction(
            fn () => $category->delete()
        );
    }
}