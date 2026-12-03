<?php

namespace App\Services;

use App\Models\Form;
use App\Models\Pet;
use App\Models\PetPhoto;
use App\Models\Thing;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class PetService
{
    public function createPet(User $user, array $data, ?UploadedFile $avatar = null): Pet
    {
        if ($avatar) {
            $mime = $avatar->getMimeType();
            $base64 = base64_encode(file_get_contents($avatar->getRealPath()));
            $data['pet_avatar_url'] = "data:{$mime};base64,{$base64}";
        }

        unset($data['pet_avatar']);

        return $user->pets()->create($data);
    }

    public function addGalleryPhoto(Pet $pet, UploadedFile $photo): bool
    {
        if ($pet->photos()->count() >= 4) {
            return false;
        }

        $mime = $photo->getMimeType();
        $base64 = base64_encode(file_get_contents($photo->getRealPath()));

        PetPhoto::create([
            'pet_id'    => $pet->petID,
            'photo_url' => "data:{$mime};base64,{$base64}",
        ]);

        return true;
    }

    public function deleteGalleryPhoto(PetPhoto $photo): void
    {
        $photo->delete();
    }

    public function getFormsWithThings()
    {
        if (Thing::count() === 0) {
            $this->seedInitialThings();
        }

        return Form::with('things')->get();
    }

    private function seedInitialThings(): void
    {
        Thing::insert([
            ['form_id' => 1, 'name' => 'Интерактивная игрушка-неваляшка', 'description' => 'Для активных игр', 'photo_url' => 'img/active-cat-1.png'],
            ['form_id' => 1, 'name' => 'Шлейка с поводком',               'description' => 'Для прогулок',      'photo_url' => 'img/active-cat-2.png'],
            ['form_id' => 1, 'name' => 'Когтеточка-подсолнух',            'description' => 'Для заточки когтей','photo_url' => 'img/active-cat-3.png'],
            ['form_id' => 1, 'name' => 'Беговое колесо для кошки',        'description' => 'Тренажер для бега', 'photo_url' => 'img/active-cat-4.png'],

            ['form_id' => 2, 'name' => 'Массажная щетка-пуходерка',       'description' => 'Уход за шерстью',   'photo_url' => 'img/passive-cat-1.png'],
            ['form_id' => 2, 'name' => 'Мягкая круглая лежанка',          'description' => 'Для уютного сна',   'photo_url' => 'img/passive-cat-2.png'],
            ['form_id' => 2, 'name' => 'Лакомство в баночке',             'description' => 'Вкусное угощение',  'photo_url' => 'img/passive-cat-3.png'],
            ['form_id' => 2, 'name' => 'Двойная миска с ушками',          'description' => 'Для корма и воды',  'photo_url' => 'img/passive-cat-4.png'],

            ['form_id' => 3, 'name' => 'Коврик для медленного кормления', 'description' => 'Против переедания', 'photo_url' => 'img/digestion-cat-1.png'],
            ['form_id' => 3, 'name' => 'Крем-лакомство для пищеварения',  'description' => 'Поддержка ЖКТ',     'photo_url' => 'img/digestion-cat-2.png'],
            ['form_id' => 3, 'name' => 'Автокормушка с дозатором',        'description' => 'Кормление по часам','photo_url' => 'img/digestion-cat-3.png'],
            ['form_id' => 3, 'name' => 'Паштет для чувствительного ЖКТ',  'description' => 'Диетический корм',  'photo_url' => 'img/digestion-cat-4.png'],
        ]);
    }
}
