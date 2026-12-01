<?php

namespace App\Validators;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProfileValidator
{
    public static function validateUpdate(array $data, int $userId): array
    {
        return Validator::make($data, [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'name')->ignore($userId, 'userID'),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId, 'userID'),
            ],
        ], [
            'name.required'  => 'Введите имя пользователя.',
            'name.unique'    => 'Этот логин уже занят другим пользователем.',
            'email.required' => 'Введите адрес эл. почты.',
            'email.email'    => 'Введите корректный адрес эл. почты.',
            'email.unique'   => 'Эта почта уже используется другим аккаунтом.',
        ])->validate();
    }
}
