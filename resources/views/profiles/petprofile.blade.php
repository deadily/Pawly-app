<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Профиль питомца</title>
    
    {{-- Подключаем стили через Vite или asset --}}
    @vite(['resources/css/style-profp.css']) 
    {{-- Если не используете Vite, замените на: <link rel="stylesheet" href="{{ asset('css/style-profp.css') }}"> --}}
</head>
<body>

    <div class="main-container">
        <header class="header">
            <div class="logo-container">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('img/logo.svg') }}" alt="Pawly Logo" class="logo-img">
                </a>
            </div>
            <nav class="top-nav">
                <span>Питомец</span>
            </nav>
        </header>

        <a href="{{ route('profile') }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="Назад" class="arrow-icon">
            <span>Назад</span>
        </a>

        {{-- Секция профиля питомца --}}
        <section class="blue-card profile-section">
            <div class="profile-photo-wrapper">
                {{-- Используем фото из БД или заглушку --}}
                <img src="{{ $pet->photo_url ?? asset('img/cat-6.png') }}" alt="Фото питомца" class="large-photo img-with-border">
            </div>
            
            <form action="{{ route('pets.update', $pet->id ?? 1) }}" method="POST" class="profile-form">
                @csrf
                @method('PUT') {{-- Для обновления данных --}}

                <div class="form-group full-width">
                    <input type="text" name="name" class="input-field" placeholder="Имя питомца" value="{{ old('name', $pet->name ?? 'Барсик') }}">
                </div>
                
                <div class="form-row">
                    <input type="text" name="nickname" class="input-field" placeholder="Кличка" value="{{ old('nickname', $pet->nickname ?? 'Мурлыка') }}">
                    <input type="date" name="birth_date" class="input-field" placeholder="Дата рождения" value="{{ old('birth_date', $pet->birth_date ?? '2020-04-12') }}">
                </div>
                
                <div class="button-row">
                    <button type="submit" class="btn btn-blue">Изменить данные</button>
                    {{-- Кнопка "Сохранить в памяти" может быть отдельным действием --}}
                    <button type="button" class="btn btn-black">Сохранить в памяти</button>
                </div>
            </form>
        </section>

        {{-- Вещи питомца --}}
        <h2 class="section-title">Вещи питомца</h2>
        <section class="blue-card gallery-grid">
            @forelse($pet->items ?? [] as $item)
                <img src="{{ asset($item->photo_url) }}" alt="{{ $item->name }}" class="item-photo img-with-border">
            @empty
                {{-- Заглушки, если вещей нет --}}
                <img src="{{ asset('img/active-cat-1.png') }}" alt="Фото 1" class="item-photo img-with-border">
                <img src="{{ asset('img/active-cat-2.png') }}" alt="Фото 2" class="item-photo img-with-border">
                <img src="{{ asset('img/active-cat-3.png') }}" alt="Фото 3" class="item-photo img-with-border">
            @endforelse
            
            <div class="add-item-box">
                <a href="{{ route('pets.items.create', $pet->id ?? 1) }}">
                    <img src="{{ asset('img/plus.svg') }}" alt="Plus" class="add">
                </a>
            </div>
        </section>

        {{-- Календарь --}}
        <h2 class="section-title">Календарик питомца</h2>
        <section class="blue-card calendar-section">
            <div class="calendar-wrapper">
                <div class="calendar-header">
                    <img src="{{ asset('img/arrow-left.svg') }}" alt="предыдущий месяц" class="arrow-icon">
                    <span class="cal-title">{{ now()->format('Y F') }}</span> {{-- Динамический месяц --}}
                    <img src="{{ asset('img/arrow-right.svg') }}" alt="следующий месяц" class="arrow-icon">
                </div>
                
                <div class="calendar-grid">
                    <div class="day-name">Пн</div>
                    <div class="day-name">Вт</div>
                    <div class="day-name">Ср</div>
                    <div class="day-name">Чт</div>
                    <div class="day-name">Пт</div>
                    <div class="day-name">Сб</div>
                    <div class="day-name">Вс</div>
                    
                    {{-- Здесь должен быть цикл для генерации дней месяца --}}
                    {{-- Для примера оставил статичную верстку, но лучше использовать PHP-логику в контроллере --}}
                    <div class="day-empty"></div><div class="day-empty"></div><div class="day-empty"></div><div class="day-empty"></div>
                    @for($i = 1; $i <= 30; $i++)
                        <div class="day-num {{ $i == now()->day ? 'active-day' : '' }}">{{ $i }}</div>
                    @endfor
                </div>
            </div>

            <div class="notes-wrapper">
                @forelse($pet->events ?? [] as $event)
                    <div class="note-input-box">
                        <div class="note-line"></div>
                        <span class="note-text">{{ $event->description }}</span>
                    </div>
                @empty
                    <div class="note-input-box">
                        <div class="note-line"></div>
                        <span class="note-text">Ветеринар: прививка против бешенства</span>
                    </div>
                @endforelse
                
                <div class="add-note-box">
                    <a href="{{ route('pets.events.create', $pet->id ?? 1) }}">
                        <img src="{{ asset('img/plus.svg') }}" alt="Plus" class="add">
                    </a>
                </div>
            </div>
        </section>

        {{-- Галерея --}}
        <h2 class="section-title">Галерея питомца</h2>
        <section class="blue-card gallery-grid bottom-gallery">
            @forelse($pet->photos ?? [] as $photo)
                <img src="{{ asset($photo->url) }}" alt="Фото питомца" class="item-photo img-with-border">
            @empty
                <img src="{{ asset('img/cat-5.png') }}" alt="Котик 1" class="item-photo img-with-border">
                <img src="{{ asset('img/cat-6.png') }}" alt="Котик 2" class="item-photo img-with-border">
                <img src="{{ asset('img/cat-7.jpeg') }}" alt="Котик 3" class="item-photo img-with-border">
            @endforelse
            
            <div class="add-item-box">
                <a href="{{ route('pets.photos.create', $pet->id ?? 1) }}">
                    <img src="{{ asset('img/plus.svg') }}" alt="Plus" class="add">
                </a>
            </div>
        </section>

        <footer class="footer">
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