<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use App\Jobs\FetchArticlesFromNewsApiOrgJob;
use App\Jobs\FetchAllArticlesJob;
use App\Models\DataSource;

class JobTest extends TestCase
{
    use RefreshDatabase;

    public function test_fetch_all_articles_job_dispatches_individual_jobs(): void
    {
        Queue::fake();

        // Create some data sources
        DataSource::create(['name' => 'NewsApiOrg']);
        DataSource::create(['name' => 'Guardian']);

        $job = new FetchAllArticlesJob();
        $job->handle();

        Queue::assertPushed(FetchArticlesFromNewsApiOrgJob::class);
    }

    public function test_fetch_news_api_org_job_runs_successfully(): void
    {
        Queue::fake();

        $job = new FetchArticlesFromNewsApiOrgJob();
        $job->handle();

        // The job should complete without throwing an exception
        $this->assertTrue(true); // Placeholder assertion
    }
}