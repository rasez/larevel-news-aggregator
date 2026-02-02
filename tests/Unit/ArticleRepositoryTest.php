<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Repositories\ArticleRepository;
use App\Models\Article;
use App\Models\Author;
use App\Models\Source;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

class ArticleRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected $articleRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->articleRepository = new ArticleRepository();
    }

    public function test_store_article_creates_new_article(): void
    {
        $data = [
            'author' => 'Test Author',
            'source' => 'Test Source',
            'title' => 'Test Article',
            'content' => 'Test Content',
            'published_at' => Carbon::now(),
            'categories' => ['Technology', 'News']
        ];

        $this->articleRepository->storeArticle($data);

        $this->assertDatabaseHas('articles', [
            'title' => 'Test Article',
            'content' => 'Test Content'
        ]);

        $this->assertDatabaseHas('authors', [
            'name' => 'Test Author'
        ]);

        $this->assertDatabaseHas('sources', [
            'name' => 'Test Source'
        ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Technology'
        ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'News'
        ]);
    }

    public function test_get_article_returns_article(): void
    {
        $article = Article::factory()->create();

        $result = $this->articleRepository->getArticle($article->id);

        $this->assertInstanceOf(Article::class, $result);
        $this->assertEquals($article->id, $result->id);
    }

    public function test_get_article_returns_null_for_nonexistent_article(): void
    {
        $result = $this->articleRepository->getArticle(99999);

        $this->assertNull($result);
    }

    public function test_get_articles_with_filters(): void
    {
        $author = Author::factory()->create();
        $source = Source::factory()->create();
        $category = Category::factory()->create(['name' => 'Technology']);

        $article = Article::factory()->create([
            'author_id' => $author->id,
            'source_id' => $source->id,
            'title' => 'PHP News'
        ]);

        $article->categories()->attach($category->id);

        $result = $this->articleRepository->getArticles(
            'PHP',           // searchQuery
            null,            // dateFilter
            'Technology',    // categoryFilter
            null,            // sourceFilter
            null,            // selectedSources
            null,            // selectedCategories
            null             // selectedAuthors
        );

        $this->assertNotNull($result);
    }
}