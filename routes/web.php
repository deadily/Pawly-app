<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AuthController;

// ==================== ПУБЛИЧНЫЕ МАРШРУТЫ ====================

// Главная страница
Route::get('/', function () {
    return view('index');
})->name('home');

// Статьи (используем префикс 'blog')
Route::resource('blog', ArticleController::class)
    ->parameters(['blog' => 'article'])
    ->names([
        'index' => 'articles.index',
        'show'  => 'articles.show',
        'create'=> 'articles.create',
        'store' => 'articles.store',
    ]);

    
// Справочники
Route::get('/types', [TypeController::class, 'index'])->name('types.index');
Route::get('/tags', [TagController::class, 'index'])->name('tags.index');

// Аутентификация (только для гостей)
Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

// ==================== ЗАЩИЩЕННЫЕ МАРШРУТЫ (требуют авторизации) ====================

Route::middleware('auth')->group(function () {
    
    // Выход из системы
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    // Главная страница после входа
    Route::get('/main', function () {
        return view('main'); 
    })->name('main');

    // Профиль пользователя
    Route::get('/profile', function () {
        $user = Auth::user();
        return view('profiles.profile', compact('user'));
    })->name('profile');

    // Обновление профиля пользователя (добавьте эту строку)
    Route::put('/profile/{id}', [App\Http\Controllers\ProfileController::class, 'update'])
        ->name('profile.update');

    // Профиль питомца
    Route::get('/pet-profile', function () {
        return view('profiles.petprofile');
    })->name('pet.profile');

    // Регистрация питомца
    Route::get('/pet-register', [PetController::class, 'create'])->name('petreg');

    // CRUD для питомцев
    Route::resource('pets', PetController::class);

    Route::post('/blog/{article}/rate', [ArticleController::class, 'rate'])
    ->name('articles.rate');
    // ==================== МОДЕРАЦИЯ СТАТЕЙ (Админ) ====================
    
    // Страница списка статей на модерацию
    Route::get('/blog/admin/pending', [ArticleController::class, 'pending'])
        ->name('articles.pending');

    // Одобрение статьи
    Route::patch('/blog/admin/{article}/approve', [ArticleController::class, 'approve'])
        ->name('articles.approve');
});