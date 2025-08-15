<?php

namespace App\Services\Interfaces;

interface CategoryServiceInterface
{
    public function getAll();
    public function getById($id);
    public function add(array $data);
    public function update($id, array $data);
    public function delete($id);
}