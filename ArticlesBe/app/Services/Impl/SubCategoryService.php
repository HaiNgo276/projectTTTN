<?php

namespace App\Services\Impl;

use App\Repositories\SubCategoryRepository;
use App\Services\Interfaces\SubCategoryServiceInterface;

class SubCategoryService implements SubCategoryServiceInterface
{
    protected $subCategoryRepository;

    public function __construct(SubCategoryRepository $subCategoryRepository)
    {
        $this->subCategoryRepository = $subCategoryRepository;
    }

    public function getByCategoryId($categoryId)
    {
        return $this->subCategoryRepository->getByCategoryId($categoryId);
    }

    public function add(array $data)
    {
        return $this->subCategoryRepository->add($data);
    }

    public function update($id, array $data)
    {
        return $this->subCategoryRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->subCategoryRepository->delete($id);
    }
}