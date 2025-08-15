<?php

namespace App\Repositories;

use App\Models\SubCategory;
use Illuminate\Support\Str;

class SubCategoryRepository
{
    public function getByCategoryId($categoryId)
    {
        return SubCategory::where('category_id', $categoryId)->get();
    }

    public function add(array $data)
    {
        return SubCategory::create($data);
    }

    public function update($id, array $data)
    {
        $subCategory = SubCategory::findOrFail($id);
        $subCategory->update($data);
        return $subCategory;
    }

    public function delete($id)
    {
        $subCategory = SubCategory::findOrFail($id);
        $subCategory->delete();
    }
}