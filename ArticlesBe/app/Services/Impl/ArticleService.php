<?php

namespace App\Services\Impl;

use App\Repositories\ArticleRepository;
use App\Services\Interfaces\ArticleServiceInterface;

class ArticleService implements ArticleServiceInterface
{
    protected $articleRepository;

    public function __construct(ArticleRepository $articleRepository)
    {
        $this->articleRepository = $articleRepository;
    }

    public function getHighlightArticles()
    {
        return $this->articleRepository->getHighlightArticles();
    }

    public function getHomeListArticles($createdAt = null)
    {
        return $this->articleRepository->getHomeListArticles($createdAt);
    }

    public function getAll()
    {
        return $this->articleRepository->getAll();
    }

    public function getById($id)
    {
        return $this->articleRepository->getById($id);
    }

    public function add(array $data)
    {
        return $this->articleRepository->add($data);
    }

    public function update($id, array $data)
    {
        return $this->articleRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->articleRepository->delete($id);
    }
}