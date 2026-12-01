<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Новая статья</title>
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
        
        <div class="container">
            <h1>Создать статью</h1>
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="title">Заголовок</label>
                <input type="text" name="title" id="title" class="form-control" 
                    value="{{ old('title') }}" placeholder="Например: Как приучить котенка к когтеточке" required maxlength="255">
            </div>

            <div class="form-group">
                <label for="content">Содержание</label>
                <textarea name="content" id="content" class="form-control" rows="10" 
                        placeholder="Поделитесь вашей историей или советом..." required>{{ old('content') }}</textarea>
            </div>

            <div class="form-group">
                <label for="tag_id">Тег</label>
                <select name="tag_id" id="tag_id" class="form-control">
                    <option value="">Без тега</option>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->getKey() }}" @selected(old('tag_id') == $tag->getKey())>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="banner_photo">Обложка статьи</label>
                <label for="banner_photo" class="file-upload-box" id="upload-box">
                    <input type="file" name="banner_photo" id="banner_photo" accept="image/*" hidden>
                    <div class="upload-placeholder" id="upload-placeholder">
                        <span class="upload-icon">📷</span>
                        <span>Нажмите, чтобы выбрать изображение (JPG, PNG, WEBP до 5 МБ)</span>
                    </div>
                    <img id="image-preview" src="" alt="Предпросмотр" class="image-preview" style="display: none;">
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Отправить на модерацию</button>
        </form>

        <script>
            document.getElementById('banner_photo').addEventListener('change', function(event) {
                const file = event.target.files[0];
                const preview = document.getElementById('image-preview');
                const placeholder = document.getElementById('upload-placeholder');

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                        placeholder.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.style.display = 'none';
                    placeholder.style.display = 'flex';
                }
            });
        </script>
</body>
</html>