<?php

namespace App\Services\Interfaces;

interface ArticleServiceInterface
{
    public function getHighlightArticles();
    public function getHomeListArticles($createdAt = null);
    public function getAll();
    public function getById($id);
    public function add(array $data);
    public function update($id, array $data);
    public function delete($id);
}