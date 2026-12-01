<?php

namespace App\Validators;

use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Support\Facades\Validator;

class AuthValidator
{
    public static function makeLogin(array $data): ValidatorContract
    {
        return Validator::make($data, [
            'email'    => ['required', 'string'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'email.required'    => 'Введите логин или адрес эл. почты.',
            'password.required' => 'Введите пароль.',
            'password.min'      => 'Пароль должен содержать не менее 6 символов.',
        ]);
    }

    public static function makeRegister(array $data): ValidatorContract
    {
        return Validator::make($data, [
            'name'        => ['required', 'string', 'max:255', 'unique:users,name'],
            'email'       => ['required', 'email', 'unique:users,email'],
            'password'    => ['required', 'string', 'min:6', 'confirmed'],
            'agree_rules' => ['accepted'],
        ], [
            'name.required'        => 'Придумайте логин.',
            'name.unique'          => 'Этот логин уже занят.',
            'email.required'       => 'Введите адрес эл. почты.',
            'email.email'          => 'Введите корректный адрес эл. почты.',
            'email.unique'         => 'Эта почта уже зарегистрирована.',
            'password.required'    => 'Придумайте пароль.',
            'password.min'         => 'Пароль должен содержать не менее 6 символов.',
            'password.confirmed'   => 'Пароли не совпадают.',
            'agree_rules.accepted' => 'Необходимо отметить согласие с правилами сайта и обработкой персональных данных.',
        ]);
    }
}
