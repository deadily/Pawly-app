<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Регистрация питомца</title>
    @vite(['resources/css/style-petreg.css', 'resources/js/app.js'])
</head>
<body>
    <div class="page-wrapper">
        <div class="card">
            <h1>Регистрация вашего питомца</h1>

            <form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="section-title">Выберите вид питомца</div>
                <div class="subtitle">На данный момент многие виды животных находятся в разработке</div>

                @php
                    $defaultIcons = [
                        'Кошка'   => 'img/icon-1.svg',
                        'Собака'  => 'img/icon-2.svg',
                        'Хомяк'   => 'img/icon-3.svg',
                        'Попугай' => 'img/icon-4.svg',
                        'Кролик'  => 'img/icon-5.svg',
                    ];
                @endphp

                <div class="pet-grid">
                    @foreach($types as $type)
                        @php
                            $isCat = mb_strtolower(trim($type->name)) === 'кошка';
                            $typeId = $type->typeID ?? $type->id;
                            $iconPath = $type->icon_url 
                                ? asset($type->icon_url) 
                                : asset($defaultIcons[$type->name] ?? 'img/icon-1.svg');
                        @endphp

                        <label class="pet-option {{ $isCat ? 'pet-option-active' : 'pet-option-disabled' }}" 
                            title="{{ $isCat ? $type->name : $type->name . ' (в разработке)' }}">
                            <input type="radio" 
                                name="type_id" 
                                value="{{ $typeId }}" 
                                {{ (old('type_id') == $typeId || (!old('type_id') && $isCat)) ? 'checked' : '' }}
                                {{ $isCat ? '' : 'disabled' }}>
                            <div class="pet-card">
                                <img src="{{ $iconPath }}" alt="{{ $type->name }}">
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('type_id') <span class="error-msg">{{ $message }}</span> @enderror

                <div class="section-title">Введите породу питомца</div>
                <div class="single-input-container">
                    <input type="text" name="breed" class="input-field" placeholder="Порода" value="{{ old('breed') }}" required>
                </div>
                @error('breed') <span class="error-msg">{{ $message }}</span> @enderror

                <div class="section-title">Введите данные питомца</div>
                
                <div class="data-section">
                    <div class="left-col">
                        <input type="text" name="name" class="input-field" placeholder="Имя" value="{{ old('name') }}" required>
                        @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                        
                        <input type="date" name="date_of_birth" class="input-field" placeholder="Дата рождения" value="{{ old('date_of_birth') }}" required>
                        @error('date_of_birth') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="right-column">
                        <label class="photo-upload">
                            <input type="file" name="pet_avatar" id="pet-avatar-input" class="is-hidden" accept="image/jpeg,image/png,image/webp">
                            <img id="pet-preview" src="" alt="Превью" class="pet-preview-img is-hidden">
                            <span id="upload-text">Фото питомца</span>
                            <span class="upload-hint">JPG, PNG, WEBP • не более 5 МБ</span>
                            <div id="file-name" class="file-name-display"></div>
                        </label>
                        @error('pet_avatar') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-submit">Продолжить</button>
            </form>
        </div>

        <a href="{{ route('main') }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="<-"> Назад
        </a>
    </div>
</body>
</html>
