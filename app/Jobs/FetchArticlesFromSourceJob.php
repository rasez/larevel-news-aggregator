<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\DataSources\Interfaces\NewsSourceInterface;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;

class FetchArticlesFromSourceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $dataSourceName;
    protected $articleRepository;

    public function __construct(string $dataSourceName)
    {
        $this->dataSourceName = $dataSourceName;
        $this->articleRepository = app(ArticleRepositoryInterface::class);
    }

    public function handle()
    {
        // Map data source names to their respective classes
        $dataSourcesMap = [
            'NewsApiOrg' => \App\Http\DataSources\NewsApiOrg::class,
            'NewsApiAi' => \App\Http\DataSources\NewsApiAi::class,
            'Guardian' => \App\Http\DataSources\Guardian::class,
            'BbcNews' => \App\Http\DataSources\BbcNews::class,
        ];

        if (!isset($dataSourcesMap[$this->dataSourceName])) {
            \Log::warning("Unknown data source in job: {$this->dataSourceName}");
            return;
        }

        $dataSourceClass = $dataSourcesMap[$this->dataSourceName];
        $dataSource = app()->make($dataSourceClass, ['articleRepository' => $this->articleRepository]);

        try {
            \Log::info("Starting to fetch articles from {$this->dataSourceName}");

            $articles = $dataSource->fetchArticles();
            $processedCount = 0;

            foreach ($articles as $articleData) {
                try {
                    $dataSource->fetchArticle($articleData);
                    $processedCount++;
                } catch (\Exception $articleException) {
                    \Log::warning("Failed to process individual article from {$this->dataSourceName}: " . $articleException->getMessage());
                    // Continue processing other articles instead of failing the entire job
                    continue;
                }
            }

            \Log::info("Successfully processed {$processedCount} out of " . count($articles) . " articles from {$this->dataSourceName}");
        } catch (\Exception $e) {
            \Log::error("Error in FetchArticlesFromSourceJob for {$this->dataSourceName}: " . $e->getMessage());
            throw $e; // Re-throw to trigger job retry mechanism
        }
    }
}