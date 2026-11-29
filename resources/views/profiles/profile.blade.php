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
                <a href="{{ route('home') }}">
                    <img src="{{ asset('img/logo.svg') }}" alt="Pawly" class="logo-img">
                </a>
            </div>
            <nav class="top-nav">
                <span class="nav-text">Пользователь</span>
            </nav>
        </header>

        <a href="{{ route('main') }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="Назад" class="back-arrow-icon">
            <span>Назад</span>
        </a>

        @isset($user)
            
            {{-- Секция информации о пользователе --}}
            <section class="blue-card user-info-section">
                <div class="avatar-container">
                    <div class="avatar-placeholder">
                        <img src="{{ $user->avatar_url ?? asset('img/profile.png') }}" 
                             alt="Аватар {{ $user->name }}" class="avatar-img">
                    </div>
                </div>

                <form action="{{ route('profile.update', $user->userID) }}" method="POST" class="user-form">
                    @csrf
                    @method('PUT')

                    <div class="input-group full-width">
                        <input type="text" name="name" class="input-field" placeholder="Имя пользователя" 
                               value="{{ old('name', $user->name) }}">
                    </div>
                    
                    <div class="form-row">
                        <input type="email" name="email" class="input-field" placeholder="Почта" 
                               value="{{ old('email', $user->email) }}">
                        
                        <input type="password" name="password" class="input-field" placeholder="Новый пароль">
                    </div>

                    <div class="buttons-row">
                        <button type="submit" class="btn btn-blue">Изменить данные</button>
                        <button type="button" class="btn btn-red" onclick="confirmDelete()">Удалить пользователя</button>
                    </div>
                </form>
            </section>

            {{-- Секция питомцев --}}
            <section class="blue-card pets-section">
                
                {{-- Слот добавления нового питомца --}}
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

                {{-- Динамический вывод питомцев --}}
                @forelse($user->pets as $pet)
                    <div class="pet-slot">
                        <div class="pet-card">
                            <img src="{{ $pet->photo_url ?? asset('img/cat-5.png') }}" 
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
            {{-- Блок на случай, если $user не передан (для отладки) --}}
            <div class="error-message" style="text-align:center; padding: 20px;">
                <p>Ошибка загрузки профиля. Данные пользователя недоступны.</p>
                <a href="{{ route('login') }}">Войти в аккаунт</a>
            </div>
        @endisset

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

    <script>
        function confirmDelete() {
            if(confirm('Вы уверены, что хотите удалить аккаунт? Это действие нельзя отменить.')) {
                alert('Функция удаления пока не реализована');
            }
        }
    </script>
</body>
</html>