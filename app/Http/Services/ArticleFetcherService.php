<?php
namespace App\Http\Services;

use App\Jobs\FetchAllArticlesJob;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;
use App\Http\Repositories\Interfaces\DataSourceRepositoryInterface;

class ArticleFetcherService
{
    protected $articleRepository;
    protected $dataSourceRepository;

    public function __construct(
        ArticleRepositoryInterface $articleRepository,
        DataSourceRepositoryInterface $dataSourceRepository
    ) {
        $this->articleRepository = $articleRepository;
        $this->dataSourceRepository = $dataSourceRepository;
    }

    public function fetchAndStoreArticles()
    {
        // Dispatch the job to fetch articles from all data sources
        FetchAllArticlesJob::dispatch();
    }
}
