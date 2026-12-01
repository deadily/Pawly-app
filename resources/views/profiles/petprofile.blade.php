<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Профиль питомца</title>
    @vite(['resources/css/style-profp.css', 'resources/js/app.js'])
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
            <div class="flash-success">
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
                        <button type="button" class="btn btn-black" id="open-memorial-btn">Сохранить в памяти</button>
                    @endif
                </div>
            </form>
        </section>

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

        <h2 class="section-title">Галерея питомца ({{ $pet->photos->count() }}/4)</h2>
        <section class="blue-card gallery-grid bottom-gallery">
            @foreach($pet->photos as $photo)
                <div class="gallery-photo-card">
                    <img src="{{ $photo->photo_url }}" alt="Фото питомца" class="item-photo img-with-border">
                    
                    <div class="photo-hover-overlay">
                        <button type="button" class="photo-action-btn view-btn" 
                                data-photo-url="{{ $photo->photo_url }}" title="Открыть фото">
                            👁
                        </button>

                        <form action="{{ route('pets.photos.destroy', [$pet->petID, $photo->photoID]) }}" method="POST" class="delete-photo-form">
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
                    <label class="add-item-box gallery-upload-label" title="Добавить фото (до 5 МБ)">
                        <input type="file" name="photo" id="gallery-photo-input" accept="image/jpeg,image/png,image/webp" hidden>
                        <img src="{{ asset('img/plus.svg') }}" alt="Plus" class="add">
                    </label>
                </form>
            @endif
        </section>

        <div id="photo-lightbox" class="photo-lightbox">
            <span class="lightbox-close" id="lightbox-close-btn">&times;</span>
            <img id="lightbox-img" src="" alt="Просмотр фото">
        </div>

        <footer class="footer">
            <div class="footer-content">
                <div class="footer-left"></div>
                <div class="copyright">©Pawly {{ date('Y') }}</div>
            </div>
        </footer>
    </div>

    <div id="memorial-modal" class="memorial-overlay">
        <div class="memorial-card" id="memorial-card">
            <h2>Очень сожалеем о вашей потере</h2>

            <p>
                Примите наши самые искренние соболезнования. Прощаться с верным другом — одно из самых тяжелых испытаний, ведь они любят нас безусловно и искренне.<br>
                Позвольте себе переживать эту боль, но помните: слезы со временем высохнут, а благодарность за счастливые годы останется с вами навсегда. Ваш любимец прожил прекрасную жизнь благодаря вам.<br>
                Найдите в себе силы идти дальше, сохраняя этот теплый свет внутри.
            </p>

            <form action="{{ route('pets.memorialize', $pet->petID) }}" method="POST" class="memorial-form">
                @csrf
                @method('PATCH')
                <button type="submit" class="memorial-confirm-btn">Сохранить в памяти</button>
            </form>
        </div>

        <div class="memorial-back-bar">
            <button type="button" class="memorial-back-btn" id="close-memorial-btn">
                <img src="{{ asset('img/arrow-left.svg') }}" alt="<-"> Назад
            </button>
        </div>
    </div>
</body>
</html>
