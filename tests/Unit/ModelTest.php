<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Article;
use App\Models\Author;
use App\Models\Source;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_belongs_to_author(): void
    {
        $author = Author::factory()->create();
        $article = Article::factory()->create(['author_id' => $author->id]);

        $this->assertInstanceOf(Author::class, $article->author);
        $this->assertEquals($author->id, $article->author->id);
    }

    public function test_article_belongs_to_source(): void
    {
        $source = Source::factory()->create();
        $article = Article::factory()->create(['source_id' => $source->id]);

        $this->assertInstanceOf(Source::class, $article->source);
        $this->assertEquals($source->id, $article->source->id);
    }

    public function test_article_has_categories(): void
    {
        $article = Article::factory()->create();
        $category = Category::factory()->create();

        $article->categories()->attach($category);

        $this->assertTrue($article->categories->contains($category));
    }
}