<?php

namespace App\Repositories;

use App\Models\Article;
use Illuminate\Support\Str;

class ArticleRepository
{
    public function getHighlightArticles()
    {
        return Article::with(['images', 'categories'])
            ->orderByDesc('created_at')
            ->take(7)
            ->get();
    }

    public function getHomeListArticles($createdAt = null)
    {
        $query = Article::with(['images', 'categories'])
            ->orderByDesc('created_at');
        if ($createdAt) {
            $query->where('created_at', '<', $createdAt);
        }
        return $query->take(10)->get();
    }

    public function getAll()
    {
        return Article::with(['images', 'categories'])->get();
    }

    public function getById($id)
    {
        return Article::with(['images', 'categories'])->findOrFail($id);
    }

    public function add(array $data)
    {
        return Article::create($data);
    }

    public function update($id, array $data)
    {
        $article = Article::findOrFail($id);
        $article->update($data);
        return $article;
    }

    public function delete($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
    }
}