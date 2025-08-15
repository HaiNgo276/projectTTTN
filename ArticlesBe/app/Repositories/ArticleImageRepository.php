<?php

namespace App\Repositories;

use App\Models\ArticleImage;
use Illuminate\Support\Str;

class ArticleImageRepository
{
    public function getByArticleId($articleId)
    {
        return ArticleImage::where('article_id', $articleId)->get();
    }

    public function add(array $data)
    {
        return ArticleImage::create($data);
    }

    public function update($id, array $data)
    {
        $image = ArticleImage::findOrFail($id);
        $image->update($data);
        return $image;
    }

    public function delete($id)
    {
        $image = ArticleImage::findOrFail($id);
        $image->delete();
    }
}