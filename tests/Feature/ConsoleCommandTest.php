<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Queue;
use App\Jobs\FetchAllArticlesJob;

class ConsoleCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_fetch_command_dispatches_job(): void
    {
        Queue::fake();

        Artisan::call('articles:fetch');

        $output = Artisan::output();

        $this->assertStringContainsString('Dispatching article fetch jobs for all data sources...', $output);
        $this->assertStringContainsString('Article fetch jobs dispatched successfully', $output);

        Queue::assertPushed(FetchAllArticlesJob::class);
    }
}