<?php

namespace App\Http\Controllers;

use App\Services\SubCategoryServiceInterface;
use App\Http\Resources\SubCategoryResource;
use Illuminate\Http\Request;
use App\Services\Interfaces\SubCategoryServiceInterface as SubCategoryService;
class SubCategoryController extends Controller
{
    protected $subCategoryService;

    public function __construct(SubCategoryService $subCategoryService)
    {
        $this->subCategoryService = $subCategoryService;
    }

    public function byCategory($categoryId)
    {
        $subCategories = $this->subCategoryService->getByCategoryId($categoryId);
        return SubCategoryResource::collection($subCategories);
    }

    public function store(Request $request)
    {
        $subCategory = $this->subCategoryService->add($request->all());
        return new SubCategoryResource($subCategory);
    }

    public function update(Request $request, $id)
    {
        $subCategory = $this->subCategoryService->update($id, $request->all());
        return new SubCategoryResource($subCategory);
    }

    public function destroy($id)
    {
        $this->subCategoryService->delete($id);
        return response()->json(['message' => 'Xóa thành công']);
    }
}