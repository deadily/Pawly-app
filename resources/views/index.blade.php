<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly — Начните свой путь длиною в любовь</title>
    
    @vite(['resources/css/app.css'])
    @vite(['resources/js/main.js'])
</head>
<body class="{{ auth()->check() ? 'auth' : '' }}"
    data-open-modal="{{ session('openLoginModal') ? 'login' : (session('openRegisterModal') ? 'register' : '') }}">
    <div class="background-image"></div>

    <div class="layout-wrapper">
        
        <header class="container">
            <div class="header-content">
                <div class="logo-container">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logo.svg') }}" alt="Pawly Logo">
                    </a>
                </div>

                <div class="login-container">
                    @auth
                        <div style="display: flex; align-items: center; gap: 20px;">
                            @can('view-admin')
                                <a href="{{ route('articles.index') }}" class="login-link" style="color: #ff6b6b; font-weight: bold; margin-right: 10px;">
                                    Модерация статей
                                </a>
                            @endcan
                            
                            @can('is-user')
                                <span style="margin-right: 10px; font-size: 0.9em; opacity: 0.8;">Добро пожаловать!</span>
                            @endcan

                            <a href="{{ route('profile') }}" class="login-link">
                                {{ auth()->user()->name }}
                                <img src="{{ asset('img/user-icon.svg') }}" class="login-icon" alt="Profile">
                            </a>
                            
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline-block;">
                                @csrf
                                <button type="submit" class="login-link" style="background:none; border:none; cursor:pointer; font-family:inherit; font-size:inherit; color:inherit; padding: 0; margin-left: 15px;">
                                    Выход
                                </button>
                            </form>
                        </div>
                    @else
                        <button type="button" id="open-login-modal" class="login-link" style="background:none; border:none; cursor:pointer; font-family:inherit; font-size:inherit; color:inherit; display:flex; align-items:center;">
                            Вход
                            <img src="{{ asset('img/sign-in.svg') }}" class="login-icon" alt="Sign In">
                        </button>
                    @endauth
                </div>
            </div>
        </header>

        <main class="container main-content">
            <h1 class="main-title">Начните свой путь длиною в любовь.</h1>

            <div class="features-container">
                <div class="feature-card">
                    <ul>
                        <li>Узнайте, какие принадлежности подходят вашему питомцу.</li>
                    </ul>
                </div>

                <div class="feature-card">
                    <ul>
                        <li>Ведите дневник питомца, чтобы запечатлеть счастливые моменты.</li>
                    </ul>
                </div>

                <div class="feature-card">
                    <ul>
                        <li>Узнавайте много полезной информации через статьи других пользователей.</li>
                    </ul>
                </div>

                <div class="feature-card">
                    <ul>
                        <li>Наслаждайтесь моментами не забывая о здоровье питомца.</li>
                    </ul>
                </div>
            </div>
        </main>

        <footer class="container footer">
            <div class="footer-content">
                <div class="footer-left">
                    <a href="https://google.com" target="_blank" rel="noopener noreferrer">
                        <img src="{{ asset('img/google.svg') }}" alt="G">
                    </a>
                </div>
                <div class="copyright">©Pawly {{ date('Y') }}</div>
            </div>
        </footer>

    </div>
    
    <!-- Модальные окна -->
    <div id="modal-overlay" class="modal-overlay"></div>

    <!-- Окно ВХОДА -->
    <div id="modal-login" class="modal-window">
        <div class="modal-content">
            <h2 class="modal-title">Вход</h2>
            
            <form action="{{ route('login') }}" method="POST" class="auth-form" novalidate>
                @csrf
                
                <div class="form-group">
                    <input type="text" name="email" placeholder="Введите адрес эл. почты/имя" 
                           value="{{ session('openLoginModal') ? old('email') : '' }}" class="styled-input">
                    @error('login_email') <span class="error-msg">{{ $message }}</span> @enderror
                    @error('email') 
                        @if(session('openLoginModal')) <span class="error-msg">{{ $message }}</span> @endif
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Введите пароль" class="styled-input">
                    @error('login_password') <span class="error-msg">{{ $message }}</span> @enderror
                    @error('password') 
                        @if(session('openLoginModal')) <span class="error-msg">{{ $message }}</span> @endif
                    @enderror
                </div>

                <button type="submit" class="btn-primary">Продолжить</button>
            </form>

            <div class="modal-footer-link">
                Нет аккаунта? <a href="#" onclick="event.preventDefault(); clearErrorsAndSwitch('register')">Зарегистрироваться</a>
            </div>
        </div>
        
        <button class="btn-back" onclick="closeModals()">
            <span class="arrow">←</span> Назад
        </button>
    </div>

    <!-- Окно РЕГИСТРАЦИИ -->
    <div id="modal-register" class="modal-window" style="display: none;">
        <div class="modal-content">
            <h2 class="modal-title">Регистрация</h2>
            
            <form action="{{ route('register') }}" method="POST" class="auth-form" novalidate>
                @csrf
                
                <div class="form-group">
                    <input type="text" name="name" placeholder="Придумайте имя" 
                           value="{{ session('openRegisterModal') ? old('name') : '' }}" class="styled-input">
                    @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Введите адрес эл. почты" 
                           value="{{ session('openRegisterModal') ? old('email') : '' }}" class="styled-input">
                    @error('email') 
                        @if(session('openRegisterModal')) <span class="error-msg">{{ $message }}</span> @endif
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Придумайте пароль" class="styled-input">
                    @error('password') 
                        @if(session('openRegisterModal')) <span class="error-msg">{{ $message }}</span> @endif
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" name="password_confirmation" placeholder="Повторите пароль" class="styled-input">
                </div>

                <div class="checkbox-group">
                    <label class="custom-checkbox">
                        <input type="checkbox" name="has_pet" value="1" {{ old('has_pet') ? 'checked' : '' }}>
                        <span class="checkmark"></span>
                        Есть ли у вас питомец? <small>(при нажатии будете переведены на страницу заполнения)</small>
                    </label>
                    
                    <label class="custom-checkbox">
                        <input type="checkbox" name="agree_rules" value="1">
                        <span class="checkmark"></span>
                        Нажимая, вы соглашаетесь с правилами сайта и обработкой персональных данных
                    </label>
                    @error('agree_rules') 
                        <span class="error-msg">{{ $message }}</span> 
                    @enderror
                </div>

                <button type="submit" class="btn-primary">Продолжить</button>
            </form>

            <div class="modal-footer-link">
                Есть аккаунт? <a href="#" onclick="event.preventDefault(); clearErrorsAndSwitch('login')">Войти</a>
            </div>
        </div>
        
        <button class="btn-back" onclick="closeModals()">
            <span class="arrow">←</span> Назад
        </button>
    </div>

    <script>
        function clearErrorsAndSwitch(target) {
            document.querySelectorAll('.error-msg').forEach(el => el.remove());
            if (typeof switchModal === 'function') {
                switchModal(target);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if(session('openLoginModal'))
                if (typeof openModal === 'function') openModal('login');
            @endif

            @if(session('openRegisterModal'))
                if (typeof openModal === 'function') openModal('register');
            @endif
        });
    </script>
</body>
</html>
