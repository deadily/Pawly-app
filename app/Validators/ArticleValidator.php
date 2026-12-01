<?php

namespace App\Validators;

use Illuminate\Support\Facades\Validator;

class ArticleValidator
{
    public static function validateStore(array $data): array
    {
        return Validator::make($data, [
            'title'        => ['required', 'string', 'max:255'],
            'content'      => ['required', 'string', 'min:10'],
            'tag_id'       => ['required', 'exists:tags,tagID'],
            'banner_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'title.required'     => 'Укажите заголовок статьи.',
            'title.max'          => 'Заголовок не должен превышать 255 символов.',
            'content.required'   => 'Напишите текст статьи.',
            'content.min'        => 'Текст статьи слишком короткий (минимум 10 символов).',
            'tag_id.required'    => 'Выберите тег для статьи.',
            'tag_id.exists'      => 'Выбранный тег не существует.',
            'banner_photo.image' => 'Файл должен быть изображением.',
            'banner_photo.mimes' => 'Допустимые форматы: JPG, PNG, WEBP.',
            'banner_photo.max'   => 'Размер картинки не должен превышать 5 МБ.',
        ])->validate();
    }


    public static function validateRate(array $data): array
    {
        return Validator::make($data, [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ], [
            'rating.required' => 'Укажите оценку.',
            'rating.integer'  => 'Оценка должна быть целым числом.',
            'rating.min'      => 'Минимальная оценка — 1.',
            'rating.max'      => 'Максимальная оценка — 5.',
        ])->validate();
    }
}
