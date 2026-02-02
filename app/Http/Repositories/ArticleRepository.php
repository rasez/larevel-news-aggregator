<?php
namespace App\Http\Repositories;

use App\Models\Article;
use App\Models\Author;
use App\Models\Source;
use App\Models\Category;
use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;

class ArticleRepository implements ArticleRepositoryInterface {

    public function storeArticle(array $data) {
        try {
            $author = Author::firstOrCreate(['name' => $data['author'] ?? 'Unknown']);
            $source = Source::firstOrCreate(['name' => $data['source'] ?? 'Unknown']);

            $article = Article::create([
                'title' => $data['title'] ?? 'No Title',
                'content' => $data['content'] ?? '',
                'published_at' => $data['published_at'] ?? now(),
                'author_id' => $author->id,
                'source_id' => $source->id,
            ]);

            // Assuming 'categories' is an array of category names
            if (isset($data['categories']) && is_array($data['categories'])) {
                foreach ($data['categories'] as $categoryName) {
                    if (!empty($categoryName)) {
                        $category = Category::firstOrCreate(['name' => $categoryName]);
                        $article->categories()->attach($category->id);
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error("Error storing article: " . $e->getMessage(), [
                'article_data' => $data
            ]);
        }
    }

    public function getArticle(int $id): ?Article {
        return Article::find($id);
    }

    public function getArticles($searchQuery, $dateFilter, $categoryFilter, $sourceFilter,$selectedSources, $selectedCategories, $selectedAuthors) {
        $query = Article::with(['source', 'author', 'categories']);

        if ($searchQuery) {
            $query = $query->search($searchQuery);
        }

        if ($dateFilter || $categoryFilter || $sourceFilter) {
            $query = $query->filter($dateFilter, $categoryFilter, $sourceFilter);
        }

        if ($selectedSources || $selectedCategories || $selectedAuthors) {
            $query = $query->userPreferences($selectedSources, $selectedCategories, $selectedAuthors);
        }

        return $query->latest('published_at')->paginate(20); // Using pagination for better performance
    }
}
