<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Статьи</title>
    
    @vite(['resources/css/style-blog.css', 'resources/js/app.js'])
</head>
<body>
    <div class="page-wrapper">
        <header class="container">
            <div class="header-content">
                <div class="logo-container">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logo.svg') }}" alt="Pawly" class="logo-img">
                    </a>
                </div>
                <nav class="top-nav">
                    <span>Статьи</span>
                </nav>
            </div>
        </header>

        <a href="{{ route('main') }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="Назад" class="back-arrow-icon">
            <span>Назад</span>
        </a>

        <div class="controls-row">
            <button class="icon-btn menu-btn">
                <img src="{{ asset('img/burger.svg') }}" alt="Menu" class="btn-icon">
            </button>
            
            <div class="search-bar">
                <img src="{{ asset('img/find.svg') }}" alt="Search" class="search-icon">
                <input type="text" class="search-input">
            </div>
        </div>

        <div class="articles-list">
            @forelse($articles as $article)
                <article class="article-card">
                    <div class="card-image-wrapper">
                        @if($article->banner_photo_url)
                            <img src="{{ $article->banner_photo_url }}" alt="{{ $article->title }}" class="card-img">
                        @else
                            <img src="{{ asset('img/cat-1.png') }}" alt="Article Image" class="card-img">
                        @endif
                    </div>
                    <div class="card-content">
                        <h3>{{ $article->title }}</h3>
                        <p>{{ Str::limit($article->content, 150) }}</p>
                        <a href="{{ route('articles.show', $article) }}" class="read-more" style="text-decoration: none; color: inherit;">
                            <span>Читать</span>
                            <img src="{{ asset('img/arrow-right.svg') }}" alt="->" class="read-arrow">
                        </a>
                    </div>
                </article>
            @empty
                <p>Статей пока нет. Станьте первым автором!</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $articles->links() }}
        </div>

        <div class="send-email-info">
            @auth
                <div class="cat-container">
                    <img src="{{ asset('img/lying-cat.png') }}" alt="Cat" class="cat-img">
                </div>
                <div class="action-block">
                    <p class="info-text">Хотите поделиться историей?</p>
                    <a href="{{ route('articles.create') }}" class="create-article-btn">
                        Написать статью
                    </a>
                </div>
            @else
                <div class="cat-container">
                    <img src="{{ asset('img/lying-cat.png') }}" alt="Cat" class="cat-img">
                </div>
                <div class="action-block">
                    <p class="info-text">Хотите написать статью? Войдите в аккаунт.</p>
                    <a href="{{ route('login') }}" class="create-article-btn login-btn">
                        Войти
                    </a>
                </div>
            @endauth
        </div>
        @can('view-admin')
            <div class="admin-moderation-window" style="border: 2px solid #ff6b6b; padding: 20px; border-radius: 12px; margin-top: 30px;">
                <h3>🔔 Заявки на публикацию</h3>
                
                @php
                    $pendingArticles = \App\Models\Article::where('is_approved', false)->get();
                @endphp

                @if($pendingArticles->isEmpty())
                    <p>Новых заявок нет.</p>
                @else
                    @foreach($pendingArticles as $pending)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee;">
                            <div>
                                <strong>{{ $pending->title }}</strong> 
                                <span style="font-size: 0.9em; color: #666;">(Автор: {{ $pending->author->name ?? 'Неизвестно' }})</span>
                            </div>
                            <form action="{{ route('articles.approve', $pending) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background: #4caf50; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer;">
                                    ✅ Одобрить
                                </button>
                            </form>
                        </div>
                    @endforeach
                @endif
            </div>
        @endcan
        <footer class="container footer">
            <div class="footer-content">
                <div class="footer-left">
                    <a href="#">
                        <img src="{{ asset('img/google.svg') }}" alt="G">
                    </a>                
                </div>
                <div class="copyright">©Pawly {{ date('Y') }}</div>
            </div>
        </footer>

    </div>
</body>
</html>