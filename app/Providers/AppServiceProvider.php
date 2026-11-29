<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Определяем шлюз для проверки прав администратора
        Gate::define('view-admin', function (User $user) {
            return $user->role_id === 1; // ROLE_ADMIN
        });

        // Шлюз для обычных пользователей
        Gate::define('is-user', function (User $user) {
            return $user->role_id === 2; // ROLE_USER
        });
    }
}