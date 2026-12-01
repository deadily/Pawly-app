<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Профиль</title>
    

    @vite(['resources/css/style-mainp.css', 'resources/js/app.js'])
</head>
<body>

    <div class="background-image"></div>

    <div class="layout-wrapper">
        
        <header>
            <div class="grid-wrapper header-grid">
                <div class="logo-container">
                    <a href="{{ route('main') }}">
                        <img src="{{ asset('img/logo.svg') }}" alt="Pawly Logo" class="logo-img">
                    </a>
                </div>
                <nav class="nav-area">
                    <a href="{{ route('articles.index') }}" class="nav-item">Статьи</a>
                    <a href="#about" class="nav-item">О нас</a>
                    <a href="{{ route('profile') }}" class="nav-item active">Профиль</a>
                </nav>
            </div>
        </header>

        <section class="promo-profile">
            <div class="grid-wrapper promo-content-grid">
                <div class="cat-promo-block">
                    @if($widgetPet)
                        @php
                            // Правильное склонение слова "день"
                            $n = abs($daysTogether) % 100;
                            $n1 = $n % 10;
                            if ($n > 10 && $n < 20) {
                                $dayWord = 'дней';
                            } elseif ($n1 > 1 && $n1 < 5) {
                                $dayWord = 'дня';
                            } elseif ($n1 == 1) {
                                $dayWord = 'день';
                            } else {
                                $dayWord = 'дней';
                            }
                        @endphp

                        <div class="promo-card together-widget-card">
                            <div class="together-title">
                                Вы вместе с {{ $widgetPet->name }}<br>
                                уже {{ $daysTogether }} {{ $dayWord }}!
                            </div>

                            <div class="together-avatars-row">
                                <a href="{{ route('pet.profile', $widgetPet->petID) }}" class="together-avatar-link" title="{{ $widgetPet->name }}">
                                    <img src="{{ $widgetPet->pet_avatar_url ?? asset('img/cat-5.png') }}" 
                                        alt="{{ $widgetPet->name }}" class="together-avatar">
                                </a>

                                <div class="together-dashed-line"></div>

                                <a href="{{ route('profile') }}" class="together-avatar-link" title="{{ $user->name }}">
                                    <img src="{{ $user->avatar_url ?? asset('img/profile.png') }}" 
                                        alt="{{ $user->name }}" class="together-avatar">
                                </a>
                            </div>
                        </div>
                    @else
                        {{-- Обычный блок с котиком, если живых питомцев еще нет --}}
                        <div class="promo-card">
                            <div class="promo-img-container">
                                <img src="{{ asset('img/cat-10.png') }}" alt="Kitten"> 
                            </div>
                            <div class="promo-text">
                                Завести кошку — значит научиться находить счастье в мелочах: в утреннем приветствии, в солнечных пятнах на полу и в бесстыдном захвате твоего рабочего места.
                            </div>
                        </div>
                        <div class="slider-dots">
                            <span class="dot active"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="article">
            <div class="grid-wrapper article-header">
                <h2>Цитаты дня</h2>
            </div>
            
            <div class="article-cards-row">
                <div class="article-card side-card">
                    <img src="{{ asset('img/dog-1.png') }}" alt="Pet" class="pet-img">
                    <div class="article-content">
                        <h3>Верные друзья‑собаки</h3>
                        <p>Собаки обладают удивительной способностью чувствовать эмоции человека и поддерживать его в трудные моменты.</p>
                    </div>
                </div>

                <div class="article-card center-card">
                    <img src="{{ asset('img/cat-8.png') }}" alt="Pet" class="pet-img">
                    <div class="article-content">
                        <h3>Котики‑терапевты</h3>
                        <p>Котики способны снижать уровень стресса и тревожности у хозяев своим мурлыканьем и ласковым поведением.</p>
                    </div>
                </div>

                <div class="article-card side-card">
                    <img src="{{ asset('img/hamster.png') }}" alt="Pet" class="pet-img">
                    <div class="article-content">
                        <h3>Хомячки: маленькие, но очаровательные</h3>
                        <p>Хомячки — идеальные питомцы для тех, кто хочет завести небольшое и неприхотливое животное.</p>
                    </div>
                </div>
            </div>
        </section>


        <footer class="footer" id="about">
            <div class="grid-wrapper footer-grid">
                <div class="cat-area">
                    <img src="{{ asset('img/lying-cat.png') }}" alt="Black Cat" class="cat-decoration">
                </div>
                <div class="footer-content">
                    <h2>Спасибо вам</h2>
                    <p class="subtitle">за то, что выбрали наш сайт</p>
                    <div class="footer-text">
                        Мы от всего сердца создали этот уголок в интернете, чтобы ваш
                        путь с питомцем стал еще осознаннее и радостнее.<br>
                        Огромное спасибо, что выбрали наш сайт!
                    </div>
                </div>
                <div class="dog-area">
                    <img src="{{ asset('img/dog.png') }}" alt="Dog Drawing" class="dog-decoration">
                </div>
                
                <div class="footer-bottom-left">
                    
                </div>
                <div class="footer-bottom-center">
                    <span class="copyright">©Pawly {{ date('Y') }}</span>
                </div>
                <div class="footer-bottom-right">
                    <a href="#"><img src="{{ asset('img/arrow-up.svg') }}" alt="Up" class="arrow-up"></a>
                </div>
            </div>
        </footer>

    </div>

</body>
</html>