<?php
namespace App\Http\DataSources;

use Illuminate\Support\Facades\Http;
use App\Http\DataSources\Interfaces\NewsSourceInterface;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;

class NewsApiAi implements NewsSourceInterface {

    protected $articleRepository;
    private $apiKey;
    private $baseUrl = "http://eventregistry.org/api/v1/article/getArticles/";

    public function __construct(ArticleRepositoryInterface $articleRepository){
        $this->apiKey = env("NEWS_API_AI_API_KEY");
        $this->articleRepository = $articleRepository;
    }

    public function fetchArticle($articleData)
    {
        $data = [];

        // Safely extract author
        $author = 'Unknown Author';
        if (isset($articleData['authors']) && is_array($articleData['authors']) && count($articleData['authors']) > 0) {
            $author = $articleData['authors'][0]['name'] ?? (is_string($articleData['authors'][0]) ? $articleData['authors'][0] : $author);
        } elseif (isset($articleData['source']['title'])) {
            $author = $articleData['source']['title'];
        }

        $data['author'] = $author;
        $data['source'] = $articleData['source']['title'] ?? 'Event Registry';
        $data['title'] = $articleData['title'] ?? 'No Title';
        $data['content'] = $articleData['body'] ?? '';
        $data['categories'] = [isset($articleData['dataType']) ? $articleData['dataType'] : 'General'];
        $data['published_at'] = $articleData['dateTimePub'] ?? now();

        $this->articleRepository->storeArticle($data);

    }

    public function fetchArticles(): array {
        $response = Http::get($this->baseUrl, [
            'apiKey' => $this->apiKey,
            "action" => "getArticles",
            "keyword" => "Barack Obama",
            "articlesPage" => 1,
            "articlesCount" => 10,
            "articlesSortBy" => "date",
            "articlesSortByAsc" => false,
            "articlesArticleBodyLen" => -1,
            "resultType" => "articles",
            "dataType" => [
              "news",
              "pr"
            ],
            "forceMaxDataTimeWindow" => 31
        ]);

        if (!$response->successful()) {
            \Log::error("Failed to fetch articles from NewsApiAi: " . $response->body());
            return [];
        }

        $data = $response->json();

        if (!isset($data['articles']['results'])) {
            \Log::error("Unexpected response format from NewsApiAi: " . json_encode($data));
            return [];
        }

        return $data['articles']['results'];
    }
}
