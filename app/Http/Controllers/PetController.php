<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Type;
use App\Validators\PetValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Form;
use App\Models\Thing;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with(['type', 'photos'])->latest()->paginate(12);
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $types = Type::all();
        return view('auth.petreg', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = PetValidator::validateStore($request->all());

        if ($request->hasFile('pet_avatar')) {
            $path = $request->file('pet_avatar')->store('pets/avatars', 'public');
            $validated['pet_avatar_url'] = Storage::url($path);
        }

        unset($validated['pet_avatar']);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->pets()->create($validated);

        return redirect()->route('profile')
            ->with('success', 'Питомец успешно зарегистрирован!');
    }

    public function show(Pet $pet)
    {
        $pet->load(['type', 'photos', 'things']);
        return view('pets.show', compact('pet'));
    }

    public function update(Request $request, Pet $pet)
    {
        if (! $pet->owner()->where('users.userID', Auth::id())->exists()) {
            abort(403, 'Вы не можете редактировать чужого питомца.');
        }

        $validated = PetValidator::validateUpdate($request->all());

        $pet->update($validated);

        return back()->with('success', 'Данные питомца обновлены!');
    }

    public function storePhoto(Request $request, Pet $pet)
    {
        if (! $pet->owner()->where('users.userID', Auth::id())->exists()) {
            abort(403);
        }

        if ($pet->photos()->count() >= 4) {
            return back()->withErrors(['photo' => 'В галерею можно загрузить максимум 4 фотографии.']);
        }

        PetValidator::validatePhoto($request->all());

        $path = $request->file('photo')->store('pets/gallery', 'public');

        $pet->photos()->create([
            'photo_url' => Storage::url($path),
        ]);

        return back()->with('success', 'Фотография добавлена в галерею!');
    }

    public function destroyPhoto(Pet $pet, \App\Models\PetPhoto $photo)
    {
        if (! $pet->owner()->where('users.userID', Auth::id())->exists() || $photo->pet_id !== $pet->petID) {
            abort(403);
        }

        $relativePath = str_replace('/storage/', '', $photo->photo_url);
        Storage::disk('public')->delete($relativePath);

        $photo->delete();

        return back()->with('success', 'Фотография удалена.');
    }
    public function memorialize(Pet $pet)
    {
        if (! $pet->owner()->where('users.userID', Auth::id())->exists()) {
            abort(403, 'Доступ запрещен.');
        }

        $pet->update(['is_alive' => false]);

        return back()->with('success', 'Питомец сохранен в памяти.');
    }

    public function recommendations(Pet $pet)
    {
        if (! $pet->owner()->where('users.userID', Auth::id())->exists()) {
            abort(403);
        }

        // Если таблица things еще пустая — заполняем её один раз с привязкой к formID (1, 2, 3)
        if (Thing::count() === 0) {
            $initialThings = [
                // form_id = 1 (Активный)
                ['form_id' => 1, 'name' => 'Интерактивная игрушка-неваляшка', 'description' => 'Для активных игр', 'photo_url' => 'img/active-cat-1.png'],
                ['form_id' => 1, 'name' => 'Шлейка с поводком',               'description' => 'Для прогулок',      'photo_url' => 'img/active-cat-2.png'],
                ['form_id' => 1, 'name' => 'Когтеточка-подсолнух',            'description' => 'Для заточки когтей','photo_url' => 'img/active-cat-3.png'],
                ['form_id' => 1, 'name' => 'Беговое колесо для кошки',        'description' => 'Тренажер для бега', 'photo_url' => 'img/active-cat-4.png'],

                // form_id = 2 (Пассивный)
                ['form_id' => 2, 'name' => 'Массажная щетка-пуходерка',       'description' => 'Уход за шерстью',   'photo_url' => 'img/passive-cat-1.png'],
                ['form_id' => 2, 'name' => 'Мягкая круглая лежанка',          'description' => 'Для уютного сна',   'photo_url' => 'img/passive-cat-2.png'],
                ['form_id' => 2, 'name' => 'Лакомство в баночке',             'description' => 'Вкусное угощение',  'photo_url' => 'img/passive-cat-3.png'],
                ['form_id' => 2, 'name' => 'Двойная миска с ушками',          'description' => 'Для корма и воды',  'photo_url' => 'img/passive-cat-4.png'],

                // form_id = 3 (Умеренный / со слабым пищеварением)
                ['form_id' => 3, 'name' => 'Коврик для медленного кормления', 'description' => 'Против переедания', 'photo_url' => 'img/digestion-cat-1.png'],
                ['form_id' => 3, 'name' => 'Крем-лакомство для пищеварения',  'description' => 'Поддержка ЖКТ',     'photo_url' => 'img/digestion-cat-2.png'],
                ['form_id' => 3, 'name' => 'Автокормушка с дозатором',        'description' => 'Кормление по часам','photo_url' => 'img/digestion-cat-3.png'],
                ['form_id' => 3, 'name' => 'Паштет для чувствительного ЖКТ',  'description' => 'Диетический корм',  'photo_url' => 'img/digestion-cat-4.png'],
            ];

            Thing::insert($initialThings);
        }

        // Загружаем все формы вместе с привязанными к ним вещами из БД
        $forms = Form::with('things')->get();

        return view('auth.recommendations', compact('pet', 'forms'));
    }

    public function storeRecommendations(Request $request, Pet $pet)
    {
        if (! $pet->owner()->where('users.userID', Auth::id())->exists()) {
            abort(403);
        }

        if ($request->filled('thing_ids')) {
            $thingIds = array_slice((array) $request->input('thing_ids'), 0, 4);
            $pet->things()->sync($thingIds);
        }

        return redirect()->route('pet.profile', $pet->petID)
            ->with('success', 'Набор вещей успешно добавлен питомцу!');
    }

}
