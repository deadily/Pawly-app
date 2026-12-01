<?php

namespace App\Validators;

use App\Models\Type;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PetValidator
{
    public static function validateStore(array $data): array
    {
        $catType = Type::whereRaw('LOWER(name) = ?', ['кошка'])->first();
        $allowedTypeIds = $catType ? [$catType->getKey()] : [];

        return Validator::make($data, [
            'name'          => ['required', 'string', 'max:255'],
            'breed'         => ['required', 'string', 'max:255'],
            'type_id'       => ['required', Rule::in($allowedTypeIds)],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'pet_avatar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required'                 => 'Введите имя питомца.',
            'breed.required'                => 'Укажите породу питомца.',
            'type_id.required'              => 'Выберите вид питомца.',
            'type_id.in'                    => 'На данный момент доступна регистрация только для кошек.',
            'date_of_birth.required'        => 'Укажите дату рождения питомца.',
            'date_of_birth.before_or_equal' => 'Дата рождения не может быть в будущем.',
            'pet_avatar.image'              => 'Файл должен быть изображением.',
            'pet_avatar.mimes'              => 'Допустимые форматы: JPG, PNG, WEBP.',
            'pet_avatar.max'                => 'Фотография не должна превышать 5 МБ.',
        ])->validate();
    }

    public static function validateUpdate(array $data): array
    {
        return Validator::make($data, [
            'name'          => ['required', 'string', 'max:255'],
            'breed'         => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'name.required'                 => 'Введите имя питомца.',
            'breed.required'                => 'Укажите породу питомца.',
            'date_of_birth.required'        => 'Укажите дату рождения питомца.',
            'date_of_birth.before_or_equal' => 'Дата рождения не может быть в будущем.',
        ])->validate();
    }

    public static function validatePhoto(array $data): array
    {
        return Validator::make($data, [
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo.required' => 'Выберите фотографию.',
            'photo.image'    => 'Файл должен быть изображением.',
            'photo.mimes'    => 'Допустимые форматы: JPG, PNG, WEBP.',
            'photo.max'      => 'Фотография не должна превышать 5 МБ.',
        ])->validate();
    }

    public static function validateRecommendations(array $data): array
    {
        return Validator::make($data, [
            'thing_ids'   => ['nullable', 'array', 'max:4'],
            'thing_ids.*' => ['integer', 'exists:things,thingID'],
        ])->validate();
    }


}
