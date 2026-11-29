<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Определить, может ли пользователь просматривать админ-панель
     */
    public function viewAdmin(User $user): bool
    {
        return $user->role_id === 1; // ROLE_ADMIN
    }

    /**
     * Определить, является ли пользователь обычным пользователем
     */
    public function isRegularUser(User $user): bool
    {
        return $user->role_id === 2; // ROLE_USER
    }
}