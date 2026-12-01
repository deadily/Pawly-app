<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Профиль питомца</title>
    @vite(['resources/css/style-profp.css']) 
</head>
<body>

    <div class="main-container">
        <header class="header">
            <div class="logo-container">
                <a href="{{ route('main') }}">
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

        @if(session('success'))
            <div style="background: #e6f7ed; color: #2e7d32; padding: 12px 18px; border-radius: 12px; margin-bottom: 20px; text-align: center;">
                {{ session('success') }}
            </div>
        @endif

        <section class="blue-card profile-section">
            <div class="profile-photo-wrapper">
                <img src="{{ $pet->pet_avatar_url ?? asset('img/cat-6.png') }}" alt="Фото питомца" class="large-photo img-with-border">
            </div>
            
            <form action="{{ route('pets.update', $pet->petID) }}" method="POST" class="profile-form">
                @csrf
                @method('PUT')

                <div class="form-group full-width">
                    <input type="text" name="name" class="input-field" placeholder="Имя питомца" 
                           value="{{ old('name', $pet->name) }}">
                </div>
                
                <div class="form-row">
                    <input type="text" name="breed" class="input-field" placeholder="Порода" 
                           value="{{ old('breed', $pet->breed) }}">
                    <input type="date" name="date_of_birth" class="input-field" placeholder="Дата рождения" 
                           value="{{ old('date_of_birth', $pet->date_of_birth ? $pet->date_of_birth->format('Y-m-d') : '') }}">
                </div>
                
                <div class="button-row">
                    <button type="submit" class="btn btn-blue">Изменить данные</button>
                    @if($pet->is_alive !== false)
                        <button type="button" class="btn btn-black" onclick="openMemorialModal()">Сохранить в памяти</button>
                    @endif
                </div>
            </form>
        </section>

        {{-- Вещи питомца --}}
        <h2 class="section-title">Вещи питомца</h2>
        <section class="blue-card gallery-grid">
            @foreach($pet->things as $thing)
                <img src="{{ asset($thing->photo_url) }}" alt="{{ $thing->name }}" title="{{ $thing->name }}" class="item-photo img-with-border">
            @endforeach
            
            @if($pet->things->isEmpty())
                <div class="add-item-box">
                    <a href="{{ route('pets.recommendations', $pet->petID) }}" title="Подобрать стартовый набор">
                        <img src="{{ asset('img/plus.svg') }}" alt="Plus" class="add">
                    </a>
                </div>
            @endif
        </section>

        <h2 class="section-title">Календарик питомца</h2>
        <section class="blue-card calendar-section">
            <div class="calendar-wrapper">
                <div class="calendar-header">
                    <img src="{{ asset('img/arrow-left.svg') }}" alt="предыдущий месяц" class="arrow-icon">
                    <span class="cal-title">{{ now()->format('Y F') }}</span>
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
                    <a href="#" title="Добавление событий в разработке">
                        <img src="{{ asset('img/plus.svg') }}" alt="Plus" class="add">
                    </a>
                </div>
            </div>
        </section>

        <h2 class="section-title">Галерея питомца ({{ $pet->photos->count() }}/4)</h2>
        <section class="blue-card gallery-grid bottom-gallery">
            @foreach($pet->photos as $photo)
                <div class="gallery-photo-card">
                    <img src="{{ $photo->photo_url }}" alt="Фото питомца" class="item-photo img-with-border">
                    
                    <div class="photo-hover-overlay">
                        <button type="button" class="photo-action-btn view-btn" 
                                onclick="openPhotoModal('{{ $photo->photo_url }}')" title="Открыть фото">
                            👁
                        </button>

                        <form action="{{ route('pets.photos.destroy', [$pet->petID, $photo->photoID]) }}" method="POST" 
                            onsubmit="return confirm('Удалить эту фотографию?');" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="photo-action-btn delete-btn" title="Удалить фото">
                                🗑
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
            
            @if($pet->photos->count() < 4)
                <form action="{{ route('pets.photos.store', $pet->petID) }}" method="POST" enctype="multipart/form-data" id="gallery-upload-form">
                    @csrf
                    <label class="add-item-box" style="cursor: pointer; display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;" title="Добавить фото (до 5 МБ)">
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" hidden 
                            onchange="if(this.files && this.files.size > 5 * 1024 * 1024) { alert('Файл больше 5 МБ!'); this.value=''; } else { document.getElementById('gallery-upload-form').submit(); }">
                        <img src="{{ asset('img/plus.svg') }}" alt="Plus" class="add">
                    </label>
                </form>
            @endif
        </section>

        <div id="photo-lightbox" class="photo-lightbox" onclick="closePhotoModal()">
            <span class="lightbox-close">&times;</span>
            <img id="lightbox-img" src="" alt="Просмотр фото" onclick="event.stopPropagation()">
        </div>

        <script>
            function openPhotoModal(url) {
                const modal = document.getElementById('photo-lightbox');
                document.getElementById('lightbox-img').src = url;
                modal.style.display = 'flex';
            }

            function closePhotoModal() {
                document.getElementById('photo-lightbox').style.display = 'none';
            }
        </script>



        <footer class="footer">
            <div class="footer-content">
                <div class="footer-left"></div>
                <div class="copyright">©Pawly {{ date('Y') }}</div>
            </div>
        </footer>
    </div>
    {{-- Модальное окно "Сохранить в памяти" --}}
    <div id="memorial-modal" class="memorial-overlay" onclick="closeMemorialModal()">
        <div class="memorial-card" onclick="event.stopPropagation()">
            <h2>Очень сожалеем о вашей потере</h2>

            <p>
                Примите наши самые искренние соболезнования. Прощаться с верным другом — одно из самых тяжелых испытаний, ведь они любят нас безусловно и искренне.<br>
                Позвольте себе переживать эту боль, но помните: слезы со временем высохнут, а благодарность за счастливые годы останется с вами навсегда. Ваш любимец прожил прекрасную жизнь благодаря вам.<br>
                Найдите в себе силы идти дальше, сохраняя этот теплый свет внутри.
            </p>

            <form action="{{ route('pets.memorialize', $pet->petID) }}" method="POST" style="margin: 0; width: 100%; display: flex; justify-content: center;">
                @csrf
                @method('PATCH')
                <button type="submit" class="memorial-confirm-btn">Сохранить в памяти</button>
            </form>
        </div>

        <div class="memorial-back-bar">
            <button type="button" class="memorial-back-btn" onclick="closeMemorialModal()">
                <img src="{{ asset('img/arrow-left.svg') }}" alt="<-"> Назад
            </button>
        </div>
    </div>

    <style>
        .memorial-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(6px);
            z-index: 9999;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .memorial-card {
            width: 100%;
            max-width: 680px;
            min-height: 440px;
            border-radius: 20px;
            padding: 50px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            color: #ffffff;
            background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.65)),
            url("{{ asset('img/saveinmemory.png') }}") center/cover no-repeat;
        }

        .memorial-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 400;
            margin-bottom: 20px;
            color: #ffffff;
        }

        .memorial-card p {
            font-family: 'Philosopher', sans-serif;
            font-size: 16px;
            line-height: 1.65;
            color: #eaeaea;
            margin-bottom: 30px;
        }

        .memorial-confirm-btn {
            width: 100%;
            max-width: 380px;
            padding: 15px 30px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background-color: rgba(10, 10, 10, 0.85);
            color: #ffffff;
            font-family: 'Philosopher', sans-serif;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.25s ease, transform 0.2s ease;
        }

        .memorial-confirm-btn:hover {
            background-color: #000000;
            transform: translateY(-2px);
        }

        .memorial-back-bar {
            width: 100%;
            max-width: 680px;
            margin-top: 16px;
            display: flex;
            justify-content: flex-start;
        }

        .memorial-back-btn {
            background: none;
            border: none;
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            color: #111;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .memorial-back-btn img {
            width: 16px;
        }
    </style>

    <script>
        function openMemorialModal() {
            document.getElementById('memorial-modal').style.display = 'flex';
        }

        function closeMemorialModal() {
            document.getElementById('memorial-modal').style.display = 'none';
        }
    </script>

</body>
</html>
