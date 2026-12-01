<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function login(array $credentials, Request $request): User
    {
        $user = User::where('email', $credentials['email'])
            ->orWhere('name', $credentials['email'])
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'login_email' => 'Аккаунт с таким логином или почтой не найден. Попробуйте зарегистрироваться.',
            ]);
        }

        if (! Hash::check($credentials['password'], $user->password_hash)) {
            throw ValidationException::withMessages([
                'login_password' => 'Неверный пароль. Попробуйте еще раз.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user;
    }

    public function register(array $data, Request $request): User
    {
        $user = User::create([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'role_id'       => User::ROLE_USER,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $user;
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
