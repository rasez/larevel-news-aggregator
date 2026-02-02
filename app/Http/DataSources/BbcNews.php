<?php
namespace App\Http\DataSources;

use Illuminate\Support\Facades\Http;
use App\Http\DataSources\Interfaces\NewsSourceInterface;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;
use Illuminate\Support\Facades\Log;

class BbcNews implements NewsSourceInterface {

    private $apiKey;
    protected $articleRepository;
    private $baseUrl = "https://bbc-news-api.vercel.app";

    public function __construct(ArticleRepositoryInterface $articleRepository){
        // This API doesn't require an API key
        $this->apiKey = null;
        $this->articleRepository = $articleRepository;
    }

    public function fetchArticle($articleData)
    {
        $data = [];
        // Handle both the new API format and the transformed format
        $data['author'] = $articleData['author'] ?? 'BBC News';
        $data['source'] = $articleData['source']['name'] ?? 'bbc-news';
        $data['title'] = $articleData['title'];
        $data['content'] = $articleData['content'] ?? $articleData['summary'] ?? $articleData['description'] ?? '';
        $data['categories'] = [$articleData['source']['category'] ?? $articleData['category'] ?? 'General'];
        $data['published_at'] = $articleData['publishedAt'] ?? now(); // BBC API may not provide exact published time

        $this->articleRepository->storeArticle($data);
    }

    public function fetchArticles(): array {
        $response = Http::get($this->baseUrl . '/news', [
            'lang' => 'english' // Specify language as English for BBC News
        ]);

        if (!$response->successful()) {
            Log::error("Failed to fetch articles from BBC News: " . $response->body());
            return [];
        }

        $data = $response->json();

        if (!isset($data['latest']) || !is_array($data['latest'])) {
            Log::error("Unexpected response format from BBC News: " . json_encode($data));
            return [];
        }

        // Transform the response to match the expected format
        $articles = [];
        foreach ($data['latest'] as $item) {
            $articles[] = [
                'title' => $item['title'],
                'description' => $item['summary'],
                'url' => $item['news_link'],
                'urlToImage' => $item['image_link'] ?? null,
                'publishedAt' => now()->toISOString(),
                'source' => [
                    'id' => 'bbc-news',
                    'name' => 'BBC News'
                ],
                'author' => 'BBC News',
                'content' => $item['summary']
            ];
        }

        return $articles;
    }
}