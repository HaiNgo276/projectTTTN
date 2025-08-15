<?php

namespace App\Services\Impl;

use App\Repositories\ArticleImageRepository;
use App\Services\Interfaces\ArticleImageServiceInterface;

class ArticleImageService implements ArticleImageServiceInterface
{
    protected $articleImageRepository;

    public function __construct(ArticleImageRepository $articleImageRepository)
    {
        $this->articleImageRepository = $articleImageRepository;
    }

    public function getByArticleId($articleId)
    {
        return $this->articleImageRepository->getByArticleId($articleId);
    }

    public function add(array $data)
    {
        return $this->articleImageRepository->add($data);
    }

    public function update($id, array $data)
    {
        return $this->articleImageRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->articleImageRepository->delete($id);
    }
}