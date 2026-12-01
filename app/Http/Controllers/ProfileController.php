<?php

namespace App\Http\Controllers;

use App\Validators\ProfileValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function update(Request $request, int $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ((int) $user->userID !== $id) {
            abort(403, 'Нельзя изменять чужой профиль.');
        }

        $validated = ProfileValidator::validateUpdate($request->all(), $user->userID);

        $user->update($validated);

        return back()->with('success', 'Профиль успешно обновлен!');
    }
}
