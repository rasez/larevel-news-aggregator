<?php

namespace App\Http\Controllers;

use App\Http\Repositories\Interfaces\ArticleRepositoryInterface;
use App\Http\Requests\ArticleRequest;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    protected $articleRepository;

    public function __construct(ArticleRepositoryInterface $articleRepository)
    {
        $this->articleRepository = $articleRepository;
    }

    /**
     * return articles
     * @param ArticleRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(ArticleRequest $request)
    {
        // Check if user is authenticated with Sanctum
        $user = $request->user();

        $searchQuery = $request->input('search');
        $dateFilter = $request->input('date');
        $categoryFilter = $request->input('category');
        $sourceFilter = $request->input('source');
        $selectedSources = $request->input('sources');
        $selectedCategories = $request->input('categories');
        $selectedAuthors = $request->input('authors');

        // Optionally use user preferences if authenticated
        if ($user && !$selectedSources && !$selectedCategories && !$selectedAuthors) {
            // You could load user preferences here if implemented
            // For now, just proceed with the provided filters
        }

        $articles = $this->articleRepository->getArticles(
            $searchQuery,
            $dateFilter,
            $categoryFilter,
            $sourceFilter,
            $selectedSources,
            $selectedCategories,
            $selectedAuthors
        );

        return response()->json($articles);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Request $request, int $id)
    {
        // Check if user is authenticated with Sanctum
        $user = $request->user();

        $article = $this->articleRepository->getArticle($id);

        if (!$article) {
            return response()->json(['error' => 'Article not found'], 404);
        }

        // You can add user-specific logic here if needed
        // For example, tracking views for authenticated users

        return response()->json($article);
    }
}
