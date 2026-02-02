<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\DataSources\NewsApiOrg;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Mockery;

class NewsApiOrgTest extends TestCase
{
    public function test_fetch_articles_successfully(): void
    {
        // Mock HTTP response
        Http::fake([
            'https://newsapi.org/v2/top-headlines*' => Http::response([
                'articles' => [
                    [
                        'author' => 'John Doe',
                        'title' => 'Test Article',
                        'description' => 'Test Description',
                        'content' => 'Test Content',
                        'publishedAt' => '2023-01-01T00:00:00Z',
                        'source' => [
                            'id' => 'test-source',
                            'name' => 'Test Source'
                        ]
                    ]
                ]
            ], 200)
        ]);

        $articleRepositoryMock = Mockery::mock(ArticleRepositoryInterface::class);
        // Note: fetchArticles only fetches the data, it doesn't store it
        // The storing happens in the fetchArticle method which is called separately
        // So we shouldn't expect storeArticle to be called here

        $newsApiOrg = new NewsApiOrg($articleRepositoryMock);

        $articles = $newsApiOrg->fetchArticles();

        $this->assertCount(1, $articles);
        $this->assertEquals('Test Article', $articles[0]['title']);
    }

    public function test_fetch_articles_handles_http_error(): void
    {
        Http::fake([
            'https://newsapi.org/v2/top-headlines*' => Http::response([], 500)
        ]);

        $articleRepositoryMock = Mockery::mock(ArticleRepositoryInterface::class);
        $articleRepositoryMock->shouldNotReceive('storeArticle');

        $newsApiOrg = new NewsApiOrg($articleRepositoryMock);
        
        $articles = $newsApiOrg->fetchArticles();
        
        $this->assertEmpty($articles);
    }

    public function test_fetch_article_stores_correctly(): void
    {
        $articleData = [
            'author' => 'John Doe',
            'title' => 'Test Article',
            'description' => 'Test Description',
            'content' => 'Test Content',
            'publishedAt' => '2023-01-01T00:00:00Z',
            'source' => [
                'id' => 'test-source',
                'name' => 'Test Source'
            ]
        ];

        $articleRepositoryMock = Mockery::mock(ArticleRepositoryInterface::class);
        $articleRepositoryMock->shouldReceive('storeArticle')
            ->once()
            ->with(Mockery::on(function ($data) {
                return $data['title'] === 'Test Article' &&
                       $data['author'] === 'John Doe' &&
                       $data['source'] === 'Test Source';
            }));

        $newsApiOrg = new NewsApiOrg($articleRepositoryMock);
        
        $newsApiOrg->fetchArticle($articleData);
    }
}