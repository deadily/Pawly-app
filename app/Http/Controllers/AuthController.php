<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    const ROLE_ADMIN = 1;
    const ROLE_USER = 2;

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'email.required' => 'Введите логин или адрес эл. почты.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать не менее 6 символов.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openLoginModal', true);
        }

        $credentials = $validator->validated();

        $user = User::where('email', $credentials['email'])
                    ->orWhere('name', $credentials['email'])
                    ->first();

        if (!$user) {
            return back()
                ->withErrors(['login_email' => 'Аккаунт с таким логином или почтой не найден. Попробуйте зарегистрироваться.'])
                ->withInput()
                ->with('openLoginModal', true);
        }

        if (!Hash::check($credentials['password'], $user->password_hash)) {
            return back()
                ->withErrors(['login_password' => 'Неверный пароль. Попробуйте еще раз.'])
                ->withInput()
                ->with('openLoginModal', true);
        }

        Auth::login($user);
        $request->session()->regenerate();
        
        if (Gate::allows('view-admin')) {
            return redirect()->route('articles.index');
        }
        
        return redirect()->route('main');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'agree_rules' => 'accepted',
        ], [
            'name.required' => 'Придумайте логин.',
            'name.unique' => 'Этот логин уже занят.',
            'email.required' => 'Введите адрес эл. почты.',
            'email.email' => 'Введите корректный адрес эл. почты.',
            'email.unique' => 'Эта почта уже зарегистрирована.',
            'password.required' => 'Придумайте пароль.',
            'password.min' => 'Пароль должен содержать не менее 6 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'agree_rules.accepted' => 'Необходимо отметить согласие с правилами сайта и обработкой персональных данных.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openRegisterModal', true);
        }

        $validated = $validator->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'role_id' => self::ROLE_USER, 
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        
        if ($request->boolean('has_pet')) {
            return redirect()->route('petreg');
        }

        return redirect()->route('main');
    }
}
