<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - {{ $article->title }}</title>
    @vite(['resources/css/style-bgex.css', 'resources/js/app.js'])
</head>
<body>
    <div class="page-wrapper">
        <header class="container">
            <div class="header-content">
                <div class="logo-container">
                    <a href="{{ route('main') }}">
                        <img src="{{ asset('img/logo.svg') }}" alt="Pawly" class="logo-img">
                    </a>
                </div>
                <nav class="top-nav">
                    <span>Статья</span>
                </nav>
            </div>
        </header>

        <a href="{{ route('articles.index') }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="Назад" class="back-arrow-icon">
            <span>Назад</span>
        </a>

        @if($article->banner_photo)
            <section class="hero-image-wrapper">
                <img src="{{ $article->banner_photo }}" alt="{{ $article->title }}" class="hero-img">
            </section>
        @endif


        <div class="content-grid">
            <article class="text-card">
                <h2>{{ $article->title }}</h2>
                
                <div class="text-body">
                    {!! nl2br(e($article->content)) !!}
                </div>
                
                <div class="article-meta">
                    Автор: {{ $article->author->name ?? 'Неизвестен' }} 
                    @if($article->created_at)
                        | {{ \Carbon\Carbon::parse($article->created_at)->format('d.m.Y') }}
                    @endif
                    @if($article->tag)
                        | Тег: {{ $article->tag->name }}
                    @endif
                </div>
            </article>
        </div>

        <section class="rating-section">
            <p class="rating-title">
                Оцените данную статью 
                <span id="avg-rating-text" class="avg-rating-text">
                    ({{ $averageRating > 0 ? 'Средняя: ' . $averageRating : 'Пока нет оценок' }})
                </span>
            </p>

            @auth
                <div class="rating-bar" id="rating-bar" 
                    data-url="{{ route('articles.rate', $article) }}" 
                    data-csrf="{{ csrf_token() }}"
                    data-current="{{ $userRating }}">
                    @for($i = 1; $i <= 5; $i++)
                        <img src="{{ asset('img/paw.svg') }}" 
                            alt="paw {{ $i }}" 
                            data-value="{{ $i }}"
                            class="paw-icon {{ $i <= $userRating ? 'active' : '' }}">
                    @endfor
                </div>
                <p id="rating-status" class="rating-status"></p>
            @else
                <div class="rating-bar rating-bar-disabled" title="Войдите, чтобы оценить">
                    @for($i = 1; $i <= 5; $i++)
                        <img src="{{ asset('img/paw.svg') }}" alt="paw" class="paw-icon">
                    @endfor
                </div>
                <p class="rating-guest-hint">Войдите в аккаунт, чтобы поставить оценку</p>
            @endauth
        </section>

        <footer class="container footer">
            <div class="footer-content">
                <div class="footer-left"></div>
                <div class="copyright">©Pawly {{ date('Y') }}</div>
            </div>
        </footer>
    </div>
</body>
</html>
