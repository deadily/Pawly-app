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
                    <a href="{{ route('home') }}">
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

            <form action="{{ route('articles.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="title">Заголовок</label>
                    <input type="text" name="title" id="title" class="form-control" required maxlength="255">
                </div>

                <div class="form-group">
                    <label for="content">Содержание</label>
                    <textarea name="content" id="content" class="form-control" rows="10" required></textarea>
                </div>

                <div class="form-group">
                    <label for="tag_id">Тег</label>
                    <select name="tag_id" id="tag_id" class="form-control">
                        <option value="">Без тега</option>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="banner_photo_url">URL баннера</label>
                    <input type="url" name="banner_photo_url" id="banner_photo_url" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Отправить на модерацию</button>
            </form>
        </div>
    </div>
</body>
</html>