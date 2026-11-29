<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    const ROLE_ADMIN = 1;

    public function index()
    {
        $articles = Article::with(['author', 'tag'])
                            ->approved()
                            ->latest()
                            ->paginate(10);
                           
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('articles.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'tag_id' => 'nullable|exists:tags,id',
            'banner_photo_url' => 'nullable|url',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['is_approved'] = false;

        Article::create($validated);

        return redirect()->route('articles.index')
                        ->with('success', 'Статья отправлена на модерацию!');
    }

    public function show(Article $article)
    {
        $article->load(['author', 'tag']);

        $userRating = 0;
        if (\Illuminate\Support\Facades\Auth::check()) {
            $userRating = \App\Models\ArticleRating::where('article_id', $article->articleID)
                ->where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->value('rating') ?? 0;
        }

        $averageRating = round(\App\Models\ArticleRating::where('article_id', $article->articleID)->avg('rating') ?? 0, 1);

        return view('articles.show', compact('article', 'userRating', 'averageRating'));
    }

    public function approve(Article $article)
    {
        if (!\Illuminate\Support\Facades\Gate::allows('view-admin')) {
            abort(403, 'Доступ запрещен');
        }

        $article->update(['is_approved' => true]);

        return redirect()->back()->with('success', 'Статья одобрена!');
    }

    public function pending()
    {
        if (!Auth::check() || Auth::user()->role_id !== self::ROLE_ADMIN) {
            abort(403, 'Доступ запрещен');
        }

        $pendingArticles = Article::with(['author', 'tag'])
                                ->where('is_approved', false)
                                ->latest()
                                ->get();

        return view('articles.pending', compact('pendingArticles'));
    }

    public function rate(Request $request, Article $article)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // Сохраняем или обновляем оценку текущего пользователя
        \App\Models\ArticleRating::updateOrCreate(
            [
                'article_id' => $article->articleID,
                'user_id'    => \Illuminate\Support\Facades\Auth::id(),
            ],
            [
                'rating' => $validated['rating'],
            ]
        );

        // Считаем новый средний рейтинг статьи
        $avgRating = \App\Models\ArticleRating::where('article_id', $article->articleID)->avg('rating');

        return response()->json([
            'success' => true,
            'rating'  => $validated['rating'],
            'average' => round($avgRating, 1),
        ]);
    }
}