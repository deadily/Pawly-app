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
                    // Сопоставляем названия видов из БД с вашими иконками, если icon_url в БД не заполнен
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

                    <label class="pet-option" 
                        title="{{ $isCat ? $type->name : $type->name . ' (в разработке)' }}"
                        style="{{ $isCat ? 'cursor: pointer;' : 'opacity: 0.4; cursor: not-allowed; filter: grayscale(100%); pointer-events: none;' }}">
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
            @error('type_id') <span class="error-msg" style="color:red; font-size: 0.85em;">{{ $message }}</span> @enderror
                <div class="section-title">Введите породу питомца</div>
                <div class="single-input-container">
                    <input type="text" name="breed" class="input-field" placeholder="Порода" value="{{ old('breed') }}" required>
                </div>
                @error('breed') <span class="error-msg" style="color:red; font-size: 0.85em;">{{ $message }}</span> @enderror

                <div class="section-title">Введите данные питомца</div>
                
                <div class="data-section">
                    <div class="left-col">
                        <input type="text" name="name" class="input-field" placeholder="Имя" value="{{ old('name') }}" required>
                        @error('name') <span class="error-msg" style="color:red; font-size: 0.85em;">{{ $message }}</span> @enderror
                        
                        <input type="date" name="date_of_birth" class="input-field" placeholder="Дата рождения" value="{{ old('date_of_birth') }}" required>
                        @error('date_of_birth') <span class="error-msg" style="color:red; font-size: 0.85em;">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="right-column">
                        <label class="photo-upload" style="cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; border: 2px dashed #8CC5EA; padding: 20px; border-radius: 12px; min-height: 130px;">
                            <input type="file" name="pet_avatar" id="pet-avatar-input" style="display: none;" accept="image/jpeg,image/png,image/webp">
                            <img id="pet-preview" src="" alt="Превью" style="display: none; max-width: 110px; max-height: 110px; border-radius: 10px; object-fit: cover; margin-bottom: 8px;">
                            <span id="upload-text">Фото питомца</span>
                            <span style="font-size: 0.78em; color: #777; margin-top: 4px;">JPG, PNG, WEBP • не более 5 МБ</span>
                            <div id="file-name" style="font-size: 0.8em; margin-top: 5px; color: #333;"></div>
                        </label>
                        @error('pet_avatar') <span class="error-msg" style="color:red; font-size: 0.85em;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-submit">Продолжить</button>
            </form>
        </div>

        <a href="{{ route('main') }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="<-"> Назад
        </a>

    </div>

    <script>
        const fileInput = document.getElementById('pet-avatar-input');
        const fileNameDisplay = document.getElementById('file-name');
        const previewImg = document.getElementById('pet-preview');
        const uploadText = document.getElementById('upload-text');
        
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    alert('Размер файла превышает 5 МБ! Выберите фото поменьше.');
                    fileInput.value = '';
                    return;
                }
                fileNameDisplay.textContent = file.name;
                uploadText.textContent = 'Изменить фото';

                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImg.src = event.target.result;
                    previewImg.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
