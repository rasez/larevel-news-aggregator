<?php
namespace App\Http\DataSources;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use App\Http\DataSources\Interfaces\NewsSourceInterface;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;

class NewsApiOrg implements NewsSourceInterface {

    private $apiKey;
    protected $articleRepository;
    private $baseUrl = "https://newsapi.org/v2/top-headlines";

    public function __construct(ArticleRepositoryInterface $articleRepository){
        $this->apiKey = env("NEWS_API_ORG_API_KEY");
        $this->articleRepository = $articleRepository;
    }

    public function fetchArticle($articleData)
    {
        $data = [];

        // Safely extract author
        $author = 'Unknown Author';
        if (!empty($articleData['author'])) {
            $author = $articleData['author'];
        } elseif (isset($articleData['source']['name'])) {
            $author = $articleData['source']['name'];
        }

        $data['author'] = $author;
        $data['source'] = $articleData['source']['name'] ?? 'NewsAPI.org';
        $data['title'] = $articleData['title'] ?? 'No Title';
        $data['content'] = !empty($articleData['content']) ? $articleData['content'] : ($articleData['description'] ?? '');
        $data['categories'] = [];
        $data['published_at'] = $articleData['publishedAt'] ?? now();

        $this->articleRepository->storeArticle($data);

    }
    public function fetchArticles(): array {
        $response = Http::get($this->baseUrl, [
            'apiKey' => $this->apiKey,
            'pageSize' => 10,
            'country' => 'us'
        ]);

        if (!$response->successful()) {
            \Log::error("Failed to fetch articles from NewsApiOrg: " . $response->body());
            return [];
        }

        $data = $response->json();

        if (!isset($data['articles'])) {
            \Log::error("Unexpected response format from NewsApiOrg: " . json_encode($data));
            return [];
        }

        return $data['articles'];
    }
}
