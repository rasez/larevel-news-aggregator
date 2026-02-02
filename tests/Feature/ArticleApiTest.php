<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Article;
use App\Models\Author;
use App\Models\Source;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ArticleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_index_endpoint_requires_authentication(): void
    {
        $response = $this->getJson('/api/articles');

        $response->assertUnauthorized();
    }

    public function test_articles_show_endpoint_requires_authentication(): void
    {
        $article = Article::factory()->create();

        $response = $this->getJson("/api/articles/{$article->id}");

        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_access_articles_index(): void
    {
        $user = $this->createUserWithToken();

        // Create some test articles
        $article = Article::factory()->create();

        $response = $this->withToken($user['token'])->getJson('/api/articles');

        $response->assertOk();
        // The response structure depends on the ArticleRepository implementation
        // It might return a simple array or a paginated response
        $response->assertJsonFragment([
            'title' => $article->title
        ]);
    }

    public function test_authenticated_user_can_access_specific_article(): void
    {
        $user = $this->createUserWithToken();

        $article = Article::factory()->create();

        $response = $this->withToken($user['token'])->getJson("/api/articles/{$article->id}");

        $response->assertOk();
        $response->assertJson([
            'id' => $article->id,
            'title' => $article->title,
            'content' => $article->content,
        ]);
    }

    public function test_articles_can_be_filtered_by_search(): void
    {
        $user = $this->createUserWithToken();

        $article = Article::factory()->create(['title' => 'PHP News Today']);

        $response = $this->withToken($user['token'])
            ->getJson('/api/articles?search=PHP');

        $response->assertOk();
    }

    public function test_nonexistent_article_returns_404(): void
    {
        $user = $this->createUserWithToken();

        $response = $this->withToken($user['token'])->getJson('/api/articles/99999');

        $response->assertNotFound();
        $response->assertJson([
            'error' => 'Article not found'
        ]);
    }

    /**
     * Helper method to create a user with an API token
     */
    private function createUserWithToken()
    {
        $user = \App\Models\User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }
}