<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Pet;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('index');
})->name('home');


Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return redirect()->route('home')->with('openLoginModal', true);
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});


Route::middleware('auth')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/main', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $alivePets = $user->pets->filter(fn ($pet) => $pet->is_alive !== false);
        $widgetPet = $alivePets->isNotEmpty() ? $alivePets->random() : null;

        $daysTogether = 0;
        if ($widgetPet && $widgetPet->date_of_birth) {
            $daysTogether = (int) $widgetPet->date_of_birth->startOfDay()->diffInDays(now()->startOfDay());
        }

        return view('main', compact('user', 'widgetPet', 'daysTogether'));
    })->name('main');

    Route::get('/profile', function () {
        $user = Auth::user();
        return view('profiles.profile', compact('user'));
    })->name('profile');

    Route::put('/profile/{id}', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile/{id}', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/pet-profile/{pet}', function (Pet $pet) {
        if (! $pet->owner()->where('users.userID', Auth::id())->exists()) {
            abort(403);
        }

        $pet->load(['type', 'photos', 'things']);
        return view('profiles.petprofile', compact('pet'));
    })->name('pet.profile');


    Route::post('/pets/{pet}/photos', [PetController::class, 'storePhoto'])
    ->name('pets.photos.store');

    Route::delete('/pets/{pet}/photos/{photo}', [PetController::class, 'destroyPhoto'])
    ->name('pets.photos.destroy');

    Route::patch('/pets/{pet}/memorialize', [PetController::class, 'memorialize'])
    ->name('pets.memorialize');

    Route::get('/pets/{pet}/recommendations', [PetController::class, 'recommendations'])
    ->name('pets.recommendations');

    Route::post('/pets/{pet}/recommendations', [PetController::class, 'storeRecommendations'])
    ->name('pets.recommendations.store');


    Route::get('/pet-register', [PetController::class, 'create'])->name('petreg');
    Route::resource('pets', PetController::class)->only(['index', 'create', 'store', 'show', 'update']);

    Route::get('/blog', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/blog/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/blog', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/blog/{article}', [ArticleController::class, 'show'])->name('articles.show');
    Route::post('/blog/{article}/rate', [ArticleController::class, 'rate'])->name('articles.rate');

    Route::middleware('admin')->group(function () {
        Route::patch('/blog/admin/{article}/approve', [ArticleController::class, 'approve'])
            ->name('articles.approve');
        Route::delete('/blog/admin/{article}/reject', [ArticleController::class, 'reject'])
            ->name('articles.reject');
    });
});