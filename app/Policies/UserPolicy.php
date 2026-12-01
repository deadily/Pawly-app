<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function update(User $currentUser, User $profileUser): bool
    {
        return $currentUser->userID === $profileUser->userID || $currentUser->isAdmin();
    }

}