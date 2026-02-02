<?php

namespace App\Providers;

use App\Http\Repositories\ArticleRepository;
use App\Http\Repositories\DataSourceRepository;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;
use App\Http\Repositories\Interfaces\DataSourceRepositoryInterface;
use App\Http\Services\ArticleFetcherService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Bind interfaces to implementations
        $this->app->bind(ArticleRepositoryInterface::class, ArticleRepository::class);
        $this->app->bind(DataSourceRepositoryInterface::class, DataSourceRepository::class);

        $this->app->bind(ArticleFetcherService::class, function ($app){
            $articleRepository = $app->make(ArticleRepositoryInterface::class);
            $dataSourceRepository = $app->make(DataSourceRepositoryInterface::class);
            return new ArticleFetcherService($articleRepository, $dataSourceRepository);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
