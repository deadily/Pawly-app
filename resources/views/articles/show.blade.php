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
                    <a href="{{ route('home') }}">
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

        <section class="hero-image-wrapper">
            @if($article->banner_photo_url)
                <img src="{{ $article->banner_photo_url }}" alt="{{ $article->title }}" class="hero-img">
            @else
                {{-- Заглушка, если картинки нет --}}
                <img src="{{ asset('img/cat-4.png') }}" alt="Нет изображения" class="hero-img">
            @endif
        </section>

        <div class="content-grid">
            <article class="text-card">
                <h2>{{ $article->title }}</h2>
                
                <div class="text-body">
                    {!! nl2br(e($article->content)) !!}
                </div>
                
                <div class="article-meta" style="margin-top: 20px; font-size: 0.9em; color: #666;">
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
                <span id="avg-rating-text" style="font-size: 0.85em; color: #666;">
                    ({{ $averageRating > 0 ? 'Средняя: ' . $averageRating : 'Пока нет оценок' }})
                </span>
            </p>

            @auth
                <div class="rating-bar" id="rating-bar" 
                    data-url="{{ route('articles.rate', $article) }}" 
                    data-current="{{ $userRating }}">
                    @for($i = 1; $i <= 5; $i++)
                        <img src="{{ asset('img/paw.svg') }}" 
                            alt="paw {{ $i }}" 
                            data-value="{{ $i }}"
                            class="paw-icon {{ $i <= $userRating ? 'active' : '' }}">
                    @endfor
                </div>
                <p id="rating-status" style="font-size: 0.85em; color: #4caf50; margin-top: 8px; height: 18px;"></p>
            @else
                <div class="rating-bar" style="opacity: 0.6; cursor: not-allowed;" title="Войдите, чтобы оценить">
                    @for($i = 1; $i <= 5; $i++)
                        <img src="{{ asset('img/paw.svg') }}" alt="paw" class="paw-icon">
                    @endfor
                </div>
                <p style="font-size: 0.85em; color: #666; margin-top: 8px;">Войдите в аккаунт, чтобы поставить оценку</p>
            @endauth
        </section>

        <style>
            .rating-bar .paw-icon {
                cursor: pointer;
                transition: filter 0.2s ease, transform 0.15s ease;
            }
            /* Затемнение лапок при наведении или после оценки */
            .rating-bar .paw-icon.hovered,
            .rating-bar .paw-icon.active {
                filter: brightness(0.55) saturate(1.6);
                transform: scale(1.08);
            }
        </style>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ratingBar = document.getElementById('rating-bar');
            if (!ratingBar) return;

            const paws = ratingBar.querySelectorAll('.paw-icon');
            const statusText = document.getElementById('rating-status');
            const avgText = document.getElementById('avg-rating-text');
            let currentRating = parseInt(ratingBar.dataset.current) || 0;

            // Функция подсветки лапок до нужного числа
            function highlightPaws(count, className) {
                paws.forEach(paw => {
                    const val = parseInt(paw.dataset.value);
                    paw.classList.toggle(className, val <= count);
                });
            }

            paws.forEach(paw => {
                // При наведении затемняем все лапки от 1 до текущей
                paw.addEventListener('mouseenter', () => {
                    const hoverVal = parseInt(paw.dataset.value);
                    paws.forEach(p => p.classList.remove('active'));
                    highlightPaws(hoverVal, 'hovered');
                });

                // При уводе мыши возвращаем сохраненную оценку
                paw.addEventListener('mouseleave', () => {
                    paws.forEach(p => p.classList.remove('hovered'));
                    highlightPaws(currentRating, 'active');
                });

                // При клике отправляем оценку на сервер
                paw.addEventListener('click', async () => {
                    const selectedRating = parseInt(paw.dataset.value);

                    try {
                        const response = await fetch(ratingBar.dataset.url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ rating: selectedRating })
                        });

                        if (response.ok) {
                            const data = await response.json();
                            currentRating = data.rating;
                            ratingBar.dataset.current = currentRating;
                            
                            paws.forEach(p => p.classList.remove('hovered'));
                            highlightPaws(currentRating, 'active');

                            if (avgText) avgText.textContent = `(Средняя: ${data.average})`;
                            if (statusText) statusText.textContent = `Спасибо! Ваша оценка: ${currentRating} из 5`;
                        }
                    } catch (error) {
                        console.error('Ошибка при отправке оценки:', error);
                    }
                });
            });
        });
        </script>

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