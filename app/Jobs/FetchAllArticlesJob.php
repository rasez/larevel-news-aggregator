<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\Repositories\Interfaces\DataSourceRepositoryInterface;

class FetchAllArticlesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $dataSourceRepository;

    public function __construct()
    {
        $this->dataSourceRepository = app(DataSourceRepositoryInterface::class);
    }

    public function handle()
    {
        $dataSources = $this->dataSourceRepository->getDataSources();

        foreach ($dataSources as $source) {
            try {
                switch ($source->name) {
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
                        \Log::warning("Unknown data source: {$source->name}");
                        break;
                }
            } catch (\Exception $e) {
                \Log::error("Failed to dispatch job for data source {$source->name}: " . $e->getMessage());
                // Continue with other data sources
                continue;
            }
        }
    }
}