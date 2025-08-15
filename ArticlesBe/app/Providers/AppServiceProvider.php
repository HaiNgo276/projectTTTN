<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Services\Impl\ArticleService;
use App\Services\Interfaces\ArticleServiceInterface;

use App\Services\Impl\CategoryService;
use App\Services\Interfaces\CategoryServiceInterface;

use App\Services\Impl\SubCategoryService;
use App\Services\Interfaces\SubCategoryServiceInterface;

use App\Services\Impl\ArticleImageService;
use App\Services\Interfaces\ArticleImageServiceInterface;

use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\SubCategoryRepository;
use App\Repositories\ArticleImageRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ArticleServiceInterface::class, ArticleService::class);
        $this->app->bind(CategoryServiceInterface::class, CategoryService::class);
        $this->app->bind(SubCategoryServiceInterface::class, SubCategoryService::class);
        $this->app->bind(ArticleImageServiceInterface::class, ArticleImageService::class);

        $this->app->singleton(ArticleRepository::class);
        $this->app->singleton(CategoryRepository::class);
        $this->app->singleton(SubCategoryRepository::class);
        $this->app->singleton(ArticleImageRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
