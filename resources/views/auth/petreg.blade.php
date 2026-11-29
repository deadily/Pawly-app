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

            @if ($errors->any())
                <div class="alert alert-danger" style="color: red; margin-bottom: 15px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="section-title">Выберите вид питомца</div>
                <div class="subtitle">На данный момент многие виды животных находятся в разработке</div>

                <div class="pet-grid">
                    @foreach($types as $type)
                        <label class="pet-option">
                            {{-- value передает ID типа в БД. name="type_id" совпадает с контроллером --}}
                            <input type="radio" name="type_id" value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'checked' : '' }}>
                            <div class="pet-card">
                                {{-- Если у типа есть картинка в БД, выводим её, иначе заглушку --}}
                                <img src="{{ $type->icon_url ?? asset('img/icon-1.svg') }}" alt="{{ $type->name }}">
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('type_id') <span class="error-msg" style="color:red; font-size: 0.8em;">{{ $message }}</span> @enderror

                <div class="section-title">Введите породу питомца</div>
                <div class="single-input-container">
                    <input type="text" name="breed" class="input-field" placeholder="Порода" value="{{ old('breed') }}">
                </div>
                @error('breed') <span class="error-msg" style="color:red; font-size: 0.8em;">{{ $message }}</span> @enderror

                <div class="section-title">Введите данные питомца</div>
                
                <div class="data-section">
                    <div class="left-col">
                        <input type="text" name="name" class="input-field" placeholder="Имя" value="{{ old('name') }}">
                        @error('name') <span class="error-msg" style="color:red; font-size: 0.8em;">{{ $message }}</span> @enderror
                        
                        <input type="text" class="input-field" placeholder="Кличка (не сохраняется)">
                        
                        <input type="date" name="date_of_birth" class="input-field" placeholder="Дата рождения" value="{{ old('date_of_birth') }}">
                        @error('date_of_birth') <span class="error-msg" style="color:red; font-size: 0.8em;">{{ $message }}</span> @enderror
                        
                        <input type="text" class="input-field" placeholder="Дата взятия питомца (не сохраняется)">
                    </div>
                    
                    <div class="right-column">
                        <label class="photo-upload" style="cursor: pointer; display: block; text-align: center; border: 2px dashed #ccc; padding: 20px; border-radius: 10px;">
                            <input type="file" name="pet_avatar_url" style="display: none;" accept="image/*">
                            <span>Фото питомца</span>
                            <div id="file-name" style="font-size: 0.8em; margin-top: 5px; color: #666;"></div>
                        </label>
                        @error('pet_avatar_url') <span class="error-msg" style="color:red; font-size: 0.8em;">{{ $message }}</span> @enderror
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
        const fileInput = document.querySelector('input[name="pet_avatar_url"]');
        const fileNameDisplay = document.getElementById('file-name');
        
        fileInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                fileNameDisplay.textContent = e.target.files[0].name;
            }
        });
    </script>
</body>
</html>