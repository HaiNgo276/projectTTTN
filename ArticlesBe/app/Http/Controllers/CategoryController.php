<?php

namespace App\Http\Controllers;

use App\Services\CategoryServiceInterface;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use App\Services\Interfaces\CategoryServiceInterface as CategoryService;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $categories = $this->categoryService->getAll();
        return CategoryResource::collection($categories);
    }

    public function show($id)
    {
        $category = $this->categoryService->getById($id);
        return new CategoryResource($category);
    }

    public function store(Request $request)
    {
        $category = $this->categoryService->add($request->all());
        return new CategoryResource($category);
    }

    public function update(Request $request, $id)
    {
        $category = $this->categoryService->update($id, $request->all());
        return new CategoryResource($category);
    }

    public function destroy($id)
    {
        $this->categoryService->delete($id);
        return response()->json(['message' => 'Xóa thành công']);
    }
}