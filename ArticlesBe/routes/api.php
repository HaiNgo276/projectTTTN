<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\ArticleImageController;

Route::prefix('v1')->group(function () {
    Route::get('articles/highlight', [ArticleController::class, 'highlight']);
    Route::get('articles/homeList', [ArticleController::class, 'homeList']);
    Route::get('articles', [ArticleController::class, 'index']);
    Route::get('articles/{id}', [ArticleController::class, 'show']);
    Route::post('articles', [ArticleController::class, 'store']);
    Route::put('articles/{id}', [ArticleController::class, 'update']);
    Route::delete('articles/{id}', [ArticleController::class, 'destroy']);

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{id}', [CategoryController::class, 'show']);
    Route::post('categories', [CategoryController::class, 'store']);
    Route::put('categories/{id}', [CategoryController::class, 'update']);
    Route::delete('categories/{id}', [CategoryController::class, 'destroy']);

    Route::get('categories/{categoryId}/subcategories', [SubCategoryController::class, 'byCategory']);
    Route::post('subcategories', [SubCategoryController::class, 'store']);
    Route::put('subcategories/{id}', [SubCategoryController::class, 'update']);
    Route::delete('subcategories/{id}', [SubCategoryController::class, 'destroy']);

    Route::get('articles/{articleId}/articleImages', [ArticleImageController::class, 'byArticle']);
    Route::post('articleImages', [ArticleImageController::class, 'store']);
    Route::put('articleImages/{id}', [ArticleImageController::class, 'update']);
    Route::delete('articleImages/{id}', [ArticleImageController::class, 'destroy']);

});