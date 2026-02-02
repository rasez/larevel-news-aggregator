<?php
namespace App\Http\DataSources;

use Illuminate\Support\Facades\Http;
use App\Http\DataSources\Interfaces\NewsSourceInterface;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;
use Illuminate\Support\Facades\Log;

class Guardian implements NewsSourceInterface {

    private $apiKey;
    private $baseUrl = "https://content.guardianapis.com/";
    protected $articleRepository;

    public function __construct(ArticleRepositoryInterface $articleRepository){
        $this->apiKey = env("GUARDIAN_API_KEY");
        $this->articleRepository = $articleRepository;
    }

    public function fetchArticle($articleData)
    {
        $response = Http::get($this->baseUrl.$articleData['id'], [
            'api-key' => $this->apiKey,
            'show-blocks' => 'body',
            'show-references' => 'author',
        ]);

        if (!$response->successful()) {
            \Log::error("Failed to fetch article details from Guardian: " . $response->body());
            return;
        }

        $content = $response->json();

        if (!isset($content['response']['content'])) {
            \Log::error("Unexpected article detail response format from Guardian: " . json_encode($content));
            return;
        }

        $articleContent = $content['response']['content'];
        $data = [];

        // Safely extract author information
        $author = "Guardian";
        if (isset($articleContent['references']) && is_array($articleContent['references'])) {
            foreach ($articleContent['references'] as $reference) {
                if (isset($reference['type']) && $reference['type'] === 'author' && isset($reference['id'])) {
                    $author = $reference['id'];
                    break;
                }
            }
        } elseif (isset($articleContent['author'])) {
            $author = $articleContent['author'];
        }

        $data['author'] = $author;
        $data['source'] = 'theguardian';
        $data['title'] = $articleContent['webTitle'] ?? '';

        // Safely extract content
        $contentText = '';
        if (isset($articleContent['blocks']['body']) && is_array($articleContent['blocks']['body']) && count($articleContent['blocks']['body']) > 0) {
            $contentText = $articleContent['blocks']['body'][0]['bodyHtml'] ?? '';
        }
        $data['content'] = $contentText;

        $data['categories'] = [isset($articleContent['sectionName']) ? $articleContent['sectionName'] : 'General'];
        $data['published_at'] = $articleContent['webPublicationDate'] ?? now();

        $this->articleRepository->storeArticle($data);
    }

    public function fetchArticles() : array{
        $response = Http::get($this->baseUrl."search", [
            'api-key' => $this->apiKey,
        ]);

        if (!$response->successful()) {
            Log::error("Failed to fetch articles from Guardian: " . $response->body());
            return [];
        }

        $data = $response->json();

        if (!isset($data['response']['results'])) {
            Log::error("Unexpected response format from Guardian: " . json_encode($data));
            return [];
        }

        return $data['response']['results'];
    }
}
