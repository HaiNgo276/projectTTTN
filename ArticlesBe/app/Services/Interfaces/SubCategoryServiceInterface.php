<?php

namespace App\Services\Interfaces;

interface SubCategoryServiceInterface
{
    public function getByCategoryId($categoryId);
    public function add(array $data);
    public function update($id, array $data);
    public function delete($id);
}