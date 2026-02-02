<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\DataSources\Guardian;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;

class FetchArticlesFromGuardianJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $articleRepository;

    public function __construct()
    {
        $this->articleRepository = app(ArticleRepositoryInterface::class);
    }

    public function handle()
    {
        $dataSource = app()->make(Guardian::class, ['articleRepository' => $this->articleRepository]);

        try {
            \Log::info("Starting to fetch articles from Guardian");

            $articles = $dataSource->fetchArticles();
            $processedCount = 0;

            foreach ($articles as $articleData) {
                try {
                    $dataSource->fetchArticle($articleData);
                    $processedCount++;
                } catch (\Exception $articleException) {
                    \Log::warning("Failed to process individual article from Guardian: " . $articleException->getMessage());
                    // Continue processing other articles instead of failing the entire job
                    continue;
                }
            }

            \Log::info("Successfully processed {$processedCount} out of " . count($articles) . " articles from Guardian");
        } catch (\Exception $e) {
            \Log::error("Error in FetchArticlesFromGuardianJob: " . $e->getMessage());
            throw $e; // Re-throw to trigger job retry mechanism
        }
    }
}