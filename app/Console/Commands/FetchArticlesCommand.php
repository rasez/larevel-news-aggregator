<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Services\ArticleFetcherService;

class FetchArticlesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'articles:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch articles from all configured data sources using queued jobs';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(ArticleFetcherService $articleFetcherService)
    {
        $this->info('Dispatching article fetch jobs for all data sources...');

        try {
            $articleFetcherService->fetchAndStoreArticles();
            $this->info('Article fetch jobs dispatched successfully. Check queue worker for processing status.');
        } catch (\Exception $e) {
            $this->error('Error during article fetch job dispatch: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}