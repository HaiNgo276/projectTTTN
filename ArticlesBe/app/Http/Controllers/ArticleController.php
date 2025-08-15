<?php

namespace App\Http\Controllers;

use App\Http\Resources\ArticleResource;
use Illuminate\Http\Request;
use App\Services\Interfaces\ArticleServiceInterface as ArticleService;

class ArticleController extends Controller
{
    protected $articleService;

    public function __construct(ArticleService $articleService)
    {
        $this->articleService = $articleService;
    }

    public function highlight()
    {
        $articles = $this->articleService->getHighlightArticles();
        return ArticleResource::collection($articles);
    }

    public function homeList(Request $request)
    {
        $createdAt = $request->query('createdAt');
        $articles = $this->articleService->getHomeListArticles($createdAt);
        return ArticleResource::collection($articles);
    }

    public function index()
    {
        $articles = $this->articleService->getAll();
        return ArticleResource::collection($articles);
    }

    public function show($id)
    {
        $article = $this->articleService->getById($id);
        return new ArticleResource($article);
    }

    public function store(Request $request)
    {
        $article = $this->articleService->add($request->all());
        return new ArticleResource($article);
    }

    public function update(Request $request, $id)
    {
        $article = $this->articleService->update($id, $request->all());
        return new ArticleResource($article);
    }

    public function destroy($id)
    {
        $this->articleService->delete($id);
        return response()->json(['message' => 'Xóa thành công']);
    }
}