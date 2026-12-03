<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/{id}', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/blog', [ArticleController::class, 'index'])->name('articles.index');

    Route::middleware('not_admin')->group(function () {
        Route::get('/main', [ProfileController::class, 'main'])->name('main');

        Route::get('/pet-profile/{pet}', [PetController::class, 'profile'])->name('pet.profile');
        Route::get('/pet-register', [PetController::class, 'create'])->name('petreg');
        Route::resource('pets', PetController::class)->only(['index', 'create', 'store', 'show', 'update']);

        Route::post('/pets/{pet}/photos', [PetController::class, 'storePhoto'])->name('pets.photos.store');
        Route::delete('/pets/{pet}/photos/{photo}', [PetController::class, 'destroyPhoto'])->name('pets.photos.destroy');
        Route::patch('/pets/{pet}/memorialize', [PetController::class, 'memorialize'])->name('pets.memorialize');
        Route::get('/pets/{pet}/recommendations', [PetController::class, 'recommendations'])->name('pets.recommendations');
        Route::post('/pets/{pet}/recommendations', [PetController::class, 'storeRecommendations'])->name('pets.recommendations.store');

        Route::get('/blog/create', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/blog', [ArticleController::class, 'store'])->name('articles.store');
        Route::post('/blog/{article}/rate', [ArticleController::class, 'rate'])->name('articles.rate');
    });

    Route::get('/blog/{article}', [ArticleController::class, 'show'])
        ->whereNumber('article')
        ->name('articles.show');

    Route::middleware('admin')->group(function () {
        Route::patch('/blog/admin/{article}/approve', [ArticleController::class, 'approve'])->name('articles.approve');
        Route::delete('/blog/admin/{article}/reject', [ArticleController::class, 'reject'])->name('articles.reject');
    });
});
