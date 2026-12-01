<?php

namespace App\Services;

use App\Models\Article;
use App\Models\ArticleRating;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ArticleService
{
    public function getPendingForAdmin()
    {
        if (! Gate::allows('view-admin')) {
            return collect();
        }

        return Article::with(['author', 'tag'])
            ->where('is_approved', false)
            ->latest()
            ->get();
    }

    public function createArticle(array $data, int $userId, ?UploadedFile $bannerPhoto = null): Article
    {
        if ($bannerPhoto) {
            $path = $bannerPhoto->store('articles', 'public');
            $data['banner_photo'] = Storage::url($path);
        } else {
            unset($data['banner_photo']);
        }

        $data['user_id'] = $userId;
        $data['is_approved'] = false;

        return Article::create($data);
    }


    public function rejectArticle(Article $article): void
    {
        if ($article->banner_photo) {
            $relativePath = str_replace('/storage/', '', $article->banner_photo);
            Storage::disk('public')->delete($relativePath);
        }

        $article->delete();
    }


    public function getArticleRatingData(Article $article, ?int $userId): array
    {
        $userRating = $userId
            ? (ArticleRating::where('article_id', $article->articleID)
                ->where('user_id', $userId)
                ->value('rating') ?? 0)
            : 0;

        $averageRating = round(
            ArticleRating::where('article_id', $article->articleID)->avg('rating') ?? 0,
            1
        );

        return [
            'userRating'    => $userRating,
            'averageRating' => $averageRating,
        ];
    }

    public function rateArticle(Article $article, int $userId, int $rating): float
    {
        ArticleRating::updateOrCreate(
            [
                'article_id' => $article->articleID,
                'user_id'    => $userId,
            ],
            [
                'rating' => $rating,
            ]
        );

        $avgRating = ArticleRating::where('article_id', $article->articleID)->avg('rating');

        return round($avgRating, 1);
    }

    public function getPaginatedApproved(int $perPage = 4, array $filters = [])
    {
        $query = Article::with(['author', 'tag'])
            ->approved()
            ->latest();

        if (! empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhereHas('author', function ($authorQuery) use ($search) {
                    $authorQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        if (! empty($filters['tag'])) {
            $query->where('tag_id', $filters['tag']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

}
