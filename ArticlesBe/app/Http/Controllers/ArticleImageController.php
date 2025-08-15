<?php

namespace App\Http\Controllers;

use App\Services\ArticleImageServiceInterface;
use App\Http\Resources\ArticleImageResource;
use Illuminate\Http\Request;
use App\Services\Interfaces\ArticleImageServiceInterface as ArticleImageService;

class ArticleImageController extends Controller
{
    protected $articleImageService;

    public function __construct(ArticleImageService $articleImageService)
    {
        $this->articleImageService = $articleImageService;
    }

    public function byArticle($articleId)
    {
        $images = $this->articleImageService->getByArticleId($articleId);
        return ArticleImageResource::collection($images);
    }

    public function store(Request $request)
    {
        $image = $this->articleImageService->add($request->all());
        return new ArticleImageResource($image);
    }

    public function update(Request $request, $id)
    {
        $image = $this->articleImageService->update($id, $request->all());
        return new ArticleImageResource($image);
    }

    public function destroy($id)
    {
        $this->articleImageService->delete($id);
        return response()->json(['message' => 'Xóa thành công']);
    }
}