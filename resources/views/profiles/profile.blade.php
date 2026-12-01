<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Профиль пользователя</title>
    @vite(['resources/css/style-pf.css']) 
</head>
<body>

    <div class="main-container">

        <header class="header">
            <div class="logo-container">
                <a href="{{ route('main') }}">
                    <img src="{{ asset('img/logo.svg') }}" alt="Pawly" class="logo-img">
                </a>
            </div>
            <nav class="top-nav" style="display: flex; align-items: center; gap: 20px;">
                <span class="nav-text">Пользователь</span>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-red" style="padding: 8px 16px; cursor: pointer;">
                        Выйти
                    </button>
                </form>
            </nav>
        </header>

        <a href="{{ route('main') }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="Назад" class="back-arrow-icon">
            <span>Назад</span>
        </a>

        @isset($user)
            
            <section class="blue-card user-info-section">
                <div class="avatar-container">
                    <div class="avatar-placeholder">
                        <img src="{{ $user->avatar_url ?? asset('img/profile.png') }}" 
                             alt="Аватар {{ $user->name }}" class="avatar-img">
                    </div>
                </div>

                @if(session('success'))
                    <div style="background: #e6f7ed; color: #2e7d32; padding: 12px 18px; border-radius: 12px; margin-bottom: 15px; text-align: center;">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div style="background: #fff0f0; color: #c62828; padding: 12px 18px; border-radius: 12px; margin-bottom: 15px;">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('profile.update', $user->userID) }}" method="POST" class="user-form">
                    @csrf
                    @method('PUT')

                    <div class="input-group full-width">
                        <input type="text" name="name" class="input-field" placeholder="Имя пользователя" 
                            value="{{ old('name', $user->name) }}" required>
                    </div>
                    
                    <div class="input-group full-width">
                        <input type="email" name="email" class="input-field" placeholder="Почта" 
                            value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="buttons-row">
                        <button type="submit" class="btn btn-blue">Изменить данные</button>
                        <button type="button" class="btn btn-red" onclick="confirmDelete()">Удалить пользователя</button>
                    </div>
                </form>
            </section>

            <section class="blue-card pets-section">
                
                <div class="pet-slot add-slot">
                    <div class="add-box">
                        <a href="{{ route('petreg') }}">
                            <img src="{{ asset('img/plus.svg') }}" alt="Добавить" class="add">
                        </a>
                    </div>
                    <a href="{{ route('petreg') }}" style="text-decoration: none;">
                        <button class="btn-white-pill">Добавить питомца</button>
                    </a>
                </div>

                @forelse($user->pets as $pet)
                    <div class="pet-slot">
                        <div class="pet-card {{ $pet->is_alive === false ? 'memorial-pet' : '' }}">
                            <img src="{{ $pet->pet_avatar_url ?? asset('img/cat-5.png') }}" 
                                alt="{{ $pet->name }}" class="pet-img">
                            <a href="{{ route('pet.profile', $pet->petID) }}">
                                <div class="pet-overlay">{{ $pet->name }}</div>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="pet-slot empty-slot"></div>
                    <div class="pet-slot empty-slot"></div>
                @endforelse

            </section>

        @else
            <div class="error-message" style="text-align:center; padding: 20px;">
                <p>Ошибка загрузки профиля. Данные пользователя недоступны.</p>
                <a href="{{ route('login') }}">Войти в аккаунт</a>
            </div>
        @endisset

        <footer class="footer">
            <div class="footer-content">
                <div class="footer-left">
                    
                </div>
                <div class="copyright">©Pawly {{ date('Y') }}</div>
            </div>
        </footer>

    </div>

    <script>
        function confirmDelete() {
            if(confirm('Вы уверены, что хотите удалить аккаунт? Это действие нельзя отменить.')) {
                alert('Функция удаления пока не реализована');
            }
        }
    </script>

    
</body>
</html>