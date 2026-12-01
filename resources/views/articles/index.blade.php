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
                    <span>Статьи</span>
                </nav>
            </div>
        </header>

        <a href="{{ route('main') }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="Назад" class="back-arrow-icon">
            <span>Назад</span>
        </a>

        @php
            $activeTag = request('tag');
        @endphp

        <div class="controls-wrapper" style="position: relative; margin-bottom: 40px;">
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

            <div class="filter-dropdown-card" id="filter-dropdown" style="display: none;">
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
                                    {{ mb_strtolower($tag->name) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <script>
            const filterBtn = document.getElementById('filter-toggle-btn');
            const filterCloseBtn = document.getElementById('filter-close-btn');
            const filterDropdown = document.getElementById('filter-dropdown');

            filterBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                filterDropdown.style.display = filterDropdown.style.display === 'none' ? 'block' : 'none';
            });

            filterCloseBtn.addEventListener('click', () => {
                filterDropdown.style.display = 'none';
            });

            document.addEventListener('click', (e) => {
                if (!filterDropdown.contains(e.target) && !filterBtn.contains(e.target)) {
                    filterDropdown.style.display = 'none';
                }
            });
        </script>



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

        @if ($articles->hasPages())
            <div class="custom-pagination">
                {{-- Кнопка "Назад" --}}
                @if ($articles->onFirstPage())
                    <span class="page-btn disabled">←</span>
                @else
                    <a href="{{ $articles->previousPageUrl() }}" class="page-btn">←</a>
                @endif

                {{-- Номера страниц --}}
                @foreach ($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
                    @if ($page == $articles->currentPage())
                        <span class="page-btn active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Кнопка "Вперед" --}}
                @if ($articles->hasMorePages())
                    <a href="{{ $articles->nextPageUrl() }}" class="page-btn">→</a>
                @else
                    <span class="page-btn disabled">→</span>
                @endif
            </div>
        @endif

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
            <div class="admin-moderation-window" style="border: 2px solid #8CC5EA; background: #f8fcff; padding: 24px; border-radius: 15px; margin-top: 30px;">
                <h3 style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: normal; margin: 0 0 20px 0;">
                    Заявки на публикацию ({{ $pendingArticles->count() }})
                </h3>

                @if($pendingArticles->isEmpty())
                    <p style="color: #666;">Новых заявок нет.</p>
                @else
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        @foreach($pendingArticles as $pending)
                            <div style="background: #fff; border: 1px solid rgba(167, 216, 243, 0.6); border-radius: 12px; padding: 18px; display: flex; gap: 20px; align-items: flex-start; box-shadow: 0 3px 10px rgba(0,0,0,0.03);">
                                
                                {{-- Превью картинки --}}
                                @if($pending->banner_photo_url)
                                    <img src="{{ $pending->banner_photo_url }}" alt="{{ $pending->title }}" 
                                        style="width: 140px; height: 140px; object-fit: cover; border-radius: 10px; flex-shrink: 0;">
                                @endif

                                <div style="flex-grow: 1; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 15px;">
                                        <div>
                                            <strong style="font-size: 20px; color: #111;">{{ $pending->title }}</strong>
                                            <div style="font-size: 14px; color: #666; margin-top: 4px;">
                                                Автор: <strong>{{ $pending->author->name ?? 'Неизвестно' }}</strong>
                                                @if($pending->tag)
                                                    • Тег: <span style="background: #e8f4fc; padding: 2px 8px; border-radius: 6px; color: #2b6cb0;">{{ $pending->tag->name }}</span>
                                                @endif
                                                @if($pending->created_at)
                                                    • {{ \Carbon\Carbon::parse($pending->created_at)->format('d.m.Y H:i') }}
                                                @endif
                                            </div>
                                        </div>

                                        <form action="{{ route('articles.approve', $pending) }}" method="POST" style="flex-shrink: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" style="background: #4caf50; color: white; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-family: 'Philosopher', sans-serif; font-size: 15px;">
                                                Одобрить
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Полный текст статьи --}}
                                    <div style="background: #f9fcff; padding: 12px 15px; border-radius: 8px; border: 1px solid #eef5fa; font-size: 15px; line-height: 1.5; color: #222; word-break: break-word; margin-top: 6px;">
                                        {!! nl2br(e($pending->content)) !!}
                                    </div>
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