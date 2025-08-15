<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Support\Str;

class CategoryRepository
{
    public function getAll()
    {
        return Category::with('subCategories')->get();
    }

    public function getById($id)
    {
        return Category::with('subCategories')->findOrFail($id);
    }

    public function add(array $data)
    {
        return Category::create($data);
    }

    public function update($id, array $data)
    {
        $category = Category::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
    }
}