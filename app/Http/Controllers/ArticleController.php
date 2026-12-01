<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use App\Services\ArticleService;
use App\Validators\ArticleValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function __construct(
        private ArticleService $articleService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'tag']);

        $articles = $this->articleService->getPaginatedApproved(4, $filters);
        $pendingArticles = $this->articleService->getPendingForAdmin();
        $tags = Tag::all();

        return view('articles.index', compact('articles', 'pendingArticles', 'tags', 'filters'));
    }


    public function create()
    {
        return view('articles.create', ['tags' => Tag::all()]);
    }

    public function store(Request $request)
    {
        $validated = ArticleValidator::validateStore($request->all());

        $this->articleService->createArticle(
            $validated,
            Auth::id(),
            $request->file('banner_photo')
        );

        return redirect()->route('articles.index')
            ->with('success', 'Статья отправлена на модерацию!');
    }

    public function show(Article $article)
    {
        $article->load(['author', 'tag']);
        $ratingData = $this->articleService->getArticleRatingData($article, Auth::id());

        return view('articles.show', array_merge(['article' => $article], $ratingData));
    }

    public function approve(Article $article)
    {
        $article->update(['is_approved' => true]);

        return redirect()->back()->with('success', 'Статья одобрена!');
    }

    public function reject(Article $article)
    {
        $this->articleService->rejectArticle($article);

        return redirect()->back()->with('success', 'Заявка отклонена и удалена.');
    }


    public function rate(Request $request, Article $article)
    {
        $validated = ArticleValidator::validateRate($request->all());

        $average = $this->articleService->rateArticle(
            $article,
            Auth::id(),
            $validated['rating']
        );

        return response()->json([
            'success' => true,
            'rating'  => $validated['rating'],
            'average' => $average,
        ]);
    }
}
