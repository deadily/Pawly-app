<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('view-admin', fn (User $user) => $user->isAdmin());

        Gate::define('is-user', fn (User $user) => $user->role_id === User::ROLE_USER);
    }
}
