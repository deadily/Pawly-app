<?php

namespace App\Http\Controllers;

use App\Validators\ProfileValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function main()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $alivePets = $user->pets->filter(fn ($pet) => $pet->is_alive !== false);
        $widgetPet = $alivePets->isNotEmpty() ? $alivePets->random() : null;

        $daysTogether = 0;
        if ($widgetPet && $widgetPet->date_of_birth) {
            $daysTogether = (int) $widgetPet->date_of_birth->startOfDay()->diffInDays(now()->startOfDay());
        }

        return view('main', compact('user', 'widgetPet', 'daysTogether'));
    }

    public function show()
    {
        $user = Auth::user();

        return view('profiles.profile', compact('user'));
    }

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

    public function destroy(Request $request, int $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ((int) $user->userID !== $id) {
            abort(403, 'Нельзя удалить чужой профиль.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->pets()->detach();
        $user->articles()->delete();
        $user->delete();

        return redirect()->route('home');
    }
}
