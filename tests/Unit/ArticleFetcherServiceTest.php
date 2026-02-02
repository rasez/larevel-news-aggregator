<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Services\ArticleFetcherService;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;
use App\Http\Repositories\Interfaces\DataSourceRepositoryInterface;
use App\Jobs\FetchAllArticlesJob;
use Illuminate\Support\Facades\Queue;
use Mockery;

class ArticleFetcherServiceTest extends TestCase
{
    public function test_fetch_and_store_articles_dispatches_job(): void
    {
        Queue::fake();

        $articleRepositoryMock = Mockery::mock(ArticleRepositoryInterface::class);
        $dataSourceRepositoryMock = Mockery::mock(DataSourceRepositoryInterface::class);

        $service = new ArticleFetcherService($articleRepositoryMock, $dataSourceRepositoryMock);

        $service->fetchAndStoreArticles();

        Queue::assertPushed(FetchAllArticlesJob::class);
    }
}