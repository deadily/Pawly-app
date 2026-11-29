<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Модерация статей</title>
</head>
<body>
    <div class="page-wrapper container">
        <h1>Статьи на модерацию</h1>
        
        <a href="{{ route('articles.index') }}" class="back-link">← Вернуться к блогу</a>

        @if($pendingArticles->isEmpty())
            <p>Нет статей, ожидающих проверки.</p>
        @else
            <div class="articles-list">
                @foreach($pendingArticles as $article)
                    <article class="article-card pending-card">
                        <div class="card-content">
                            <h3>{{ $article->title }}</h3>
                            <p><strong>Автор:</strong> {{ $article->author->name ?? 'Неизвестно' }}</p>
                            <p>{{ Str::limit($article->content, 100) }}</p>
                            
                            <form action="{{ route('articles.approve', $article->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-approve">
                                    ✅ Одобрить статью
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>