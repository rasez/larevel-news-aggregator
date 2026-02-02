<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\FetchArticlesFromNewsApiOrgJob;
use App\Jobs\FetchArticlesFromNewsApiAiJob;
use App\Jobs\FetchArticlesFromGuardianJob;
use App\Jobs\FetchArticlesFromBbcNewsJob;

class FetchArticlesFromSourceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'articles:fetch-from-source {source : The data source to fetch from (NewsApiOrg|NewsApiAi|Guardian|BbcNews)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch articles from a specific data source using queued jobs';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $source = $this->argument('source');
        
        $this->info("Dispatching article fetch job for {$source}...");

        switch ($source) {
            case 'NewsApiOrg':
                FetchArticlesFromNewsApiOrgJob::dispatch();
                break;
            case 'NewsApiAi':
                FetchArticlesFromNewsApiAiJob::dispatch();
                break;
            case 'Guardian':
                FetchArticlesFromGuardianJob::dispatch();
                break;
            case 'BbcNews':
                FetchArticlesFromBbcNewsJob::dispatch();
                break;
            default:
                $this->error("Unknown data source: {$source}. Valid options are: NewsApiOrg, NewsApiAi, Guardian, BbcNews");
                return 1;
        }

        $this->info("Article fetch job for {$source} dispatched successfully. Check queue worker for processing status.");
        return 0;
    }
}