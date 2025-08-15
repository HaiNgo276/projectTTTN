<?php

namespace App\Services\Interfaces;

interface ArticleImageServiceInterface
{
    public function getByArticleId($articleId);
    public function add(array $data);
    public function update($id, array $data);
    public function delete($id);
}