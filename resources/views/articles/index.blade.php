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
                    <a href="{{ route('main') }}">
                        <img src="{{ asset('img/logo.svg') }}" alt="Pawly" class="logo-img">
                    </a>
                </div>
                <nav class="top-nav">
                    @can('view-admin')
                        <a href="{{ route('profile') }}">Профиль</a>
                    @else
                        <span>Статьи</span>
                    @endcan
                </nav>
            </div>
        </header>

        @cannot('view-admin')
            <a href="{{ route('main') }}" class="back-link">
                <img src="{{ asset('img/arrow-left.svg') }}" alt="Назад" class="back-arrow-icon">
                <span>Назад</span>
            </a>

            @php
                $activeTag = request('tag');
            @endphp

            <div class="controls-wrapper">
                <form action="{{ route('articles.index') }}" method="GET" class="controls-row search-filter-form">
                    @if($activeTag)
                        <input type="hidden" name="tag" value="{{ $activeTag }}">
                    @endif

                    <button type="button" class="icon-btn menu-btn {{ $activeTag ? 'has-active-filter' : '' }}" id="filter-toggle-btn" title="Фильтр">
                        <img src="{{ asset('img/burger.svg') }}" alt="Menu" class="btn-icon">
                    </button>
                    
                    <div class="search-bar">
                        <input type="text" 
                            name="search" 
                            class="search-input" 
                            placeholder="Поиск по названию статьи или автору..." 
                            value="{{ request('search') }}">
                        @if(request('search') || $activeTag)
                            <a href="{{ route('articles.index') }}" class="clear-search-btn" title="Сбросить">✕</a>
                        @endif
                    </div>
                </form>

                <div class="filter-dropdown-card is-hidden" id="filter-dropdown">
                    <div class="filter-header">
                        <button type="button" class="filter-close-burger" id="filter-close-btn">
                            <img src="{{ asset('img/burger.svg') }}" alt="Close">
                        </button>
                        <span class="filter-title">Фильтр</span>
                        @if($activeTag)
                            <a href="{{ route('articles.index', ['search' => request('search')]) }}" class="filter-reset-link">Сбросить</a>
                        @endif
                    </div>

                    <div class="filter-single-col">
                        <div class="filter-col-title">Вид</div>
                        <ul class="filter-list">
                            @foreach($tags as $tag)
                                @php
                                    $tagId = (string) ($tag->tagID ?? $tag->id);
                                    $isSelected = (string) $activeTag === $tagId;
                                    $url = request()->fullUrlWithQuery([
                                        'tag'  => $isSelected ? null : $tagId,
                                        'page' => null,
                                    ]);
                                @endphp
                                <li>
                                    <a href="{{ $url }}" class="filter-link {{ $isSelected ? 'active' : '' }}">
                                        {{ $tag->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="articles-list">
                @forelse($articles as $article)
                    <article class="article-card {{ !$article->banner_photo ? 'no-image' : '' }}">
                        @if($article->banner_photo)
                            <div class="card-image-wrapper">
                                <img src="{{ $article->banner_photo }}" alt="{{ $article->title }}" class="card-img">
                            </div>
                        @endif
                        <div class="card-content">
                            <h3>{{ $article->title }}</h3>
                            <p>{{ Str::limit($article->content, 150) }}</p>
                            <a href="{{ route('articles.show', $article) }}" class="read-more">
                                <span>Читать</span>
                                <img src="{{ asset('img/arrow-right.svg') }}" alt="->" class="read-arrow">
                            </a>
                        </div>
                    </article>
                @empty
                    <p>Статей пока нет. Станьте первым автором!</p>
                @endforelse
            </div>

            @if ($articles->hasPages())
                <div class="custom-pagination">
                    @if ($articles->onFirstPage())
                        <span class="page-btn disabled">←</span>
                    @else
                        <a href="{{ $articles->previousPageUrl() }}" class="page-btn">←</a>
                    @endif

                    @foreach ($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
                        @if ($page == $articles->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($articles->hasMorePages())
                        <a href="{{ $articles->nextPageUrl() }}" class="page-btn">→</a>
                    @else
                        <span class="page-btn disabled">→</span>
                    @endif
                </div>
            @endif

            <div class="send-email-info">
                <div class="cat-container">
                    <img src="{{ asset('img/lying-cat.png') }}" alt="Cat" class="cat-img">
                </div>
                <div class="action-block">
                    <p class="info-text">Хотите поделиться историей?</p>
                    <a href="{{ route('articles.create') }}" class="create-article-btn">
                        Написать статью
                    </a>
                </div>
            </div>
        @endcannot

        @can('view-admin')
            <div class="admin-moderation-window">
                <h3 class="admin-moderation-title">
                    Заявки на публикацию ({{ $pendingArticles->count() }})
                </h3>

                @if($pendingArticles->isEmpty())
                    <p class="admin-empty-text">Новых заявок нет.</p>
                @else
                    <div class="admin-pending-list">
                        @foreach($pendingArticles as $pending)
                            <div class="admin-pending-card">
                                @if($pending->banner_photo)
                                    <img src="{{ $pending->banner_photo }}" alt="{{ $pending->title }}" class="admin-pending-img">
                                @endif

                                <div class="admin-pending-body">
                                    <div class="admin-pending-header">
                                        <div>
                                            <strong class="admin-pending-title">{{ $pending->title }}</strong>
                                            <div class="admin-pending-meta">
                                                Автор: <strong>{{ $pending->author->name ?? 'Неизвестно' }}</strong>
                                                @if($pending->tag)
                                                    • Тег: <span class="admin-pending-tag">{{ $pending->tag->name }}</span>
                                                @endif
                                                @if($pending->created_at)
                                                    • {{ \Carbon\Carbon::parse($pending->created_at)->format('d.m.Y H:i') }}
                                                @endif
                                            </div>
                                        </div>

                                        <div class="admin-actions">
                                            <form action="{{ route('articles.approve', $pending) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-approve">Одобрить</button>
                                            </form>

                                            <form action="{{ route('articles.reject', $pending) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-reject">Отклонить</button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="admin-pending-content">
                                        {!! nl2br(e($pending->content)) !!}
                                    </div>
                                </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endcan


        <footer class="container footer">
            <div class="footer-content">
                <div class="footer-left">
                                   
                </div>
                <div class="copyright">©Pawly {{ date('Y') }}</div>
            </div>
        </footer>

    </div>
</body>
</html>