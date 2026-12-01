<!DOCTYPE html>
<html lang="ru"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Pawly - Страница не найдена</title> 
    @vite(['resources/css/style-404.css', 'resources/js/app.js'])
</head> 
<body> 
    <div class="background-image"></div>

    <div class="layout-wrapper">
        <header class="container">
            <div class="header-content">
                <div class="logo-container">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('img/logo.svg') }}" alt="Pawly Logo">
                    </a>
                </div>
            </div>
        </header>

        <main class="container main-content error-content">
            <div class="error-card">
                <h1 class="error-title">404</h1>
                <p class="error-text">Упс! Кажется, эта страница убежала на прогулку.</p>
                <a href="{{ url('/') }}" class="back-home-btn">Вернуться домой</a>
            </div>
        </main>

        <footer class="container footer">
            <div class="footer-content">
                <div class="copyright">©Pawly {{ date('Y') }}</div>
            </div>
        </footer>
    </div>
</body> 
</html>
