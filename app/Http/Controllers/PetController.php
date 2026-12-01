<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetPhoto;
use App\Models\Type;
use App\Services\PetService;
use App\Validators\PetValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetController extends Controller
{
    public function __construct(
        private PetService $petService
    ) {}

    public function index()
    {
        $pets = Pet::with(['type', 'photos'])->latest()->paginate(12);
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        return view('auth.petreg', ['types' => Type::all()]);
    }

    public function store(Request $request)
    {
        $validated = PetValidator::validateStore($request->all());

        $this->petService->createPet(
            Auth::user(),
            $validated,
            $request->file('pet_avatar')
        );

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
        $this->authorizeOwner($pet);

        $validated = PetValidator::validateUpdate($request->all());
        $pet->update($validated);

        return back()->with('success', 'Данные питомца обновлены!');
    }

    public function storePhoto(Request $request, Pet $pet)
    {
        $this->authorizeOwner($pet);
        PetValidator::validatePhoto($request->all());

        if (! $this->petService->addGalleryPhoto($pet, $request->file('photo'))) {
            return back()->withErrors(['photo' => 'В галерею можно загрузить максимум 4 фотографии.']);
        }

        return back()->with('success', 'Фотография добавлена в галерею!');
    }

    public function destroyPhoto(Pet $pet, PetPhoto $photo)
    {
        $this->authorizeOwner($pet);

        if ((int) $photo->pet_id !== (int) $pet->petID) {
            abort(403);
        }

        $this->petService->deleteGalleryPhoto($photo);

        return back()->with('success', 'Фотография удалена.');
    }

    public function memorialize(Pet $pet)
    {
        $this->authorizeOwner($pet);

        $pet->update(['is_alive' => false]);

        return back()->with('success', 'Питомец сохранен в памяти.');
    }

    public function recommendations(Pet $pet)
    {
        $this->authorizeOwner($pet);

        $forms = $this->petService->getFormsWithThings();

        return view('auth.recommendations', compact('pet', 'forms'));
    }

    public function storeRecommendations(Request $request, Pet $pet)
    {
        $this->authorizeOwner($pet);

        $validated = $request->validate([
            'thing_ids'   => ['nullable', 'array', 'max:4'],
            'thing_ids.*' => ['integer', 'exists:things,thingID'],
        ]);

        $pet->things()->sync($validated['thing_ids'] ?? []);

        return redirect()->route('pet.profile', $pet->petID)
            ->with('success', 'Набор вещей успешно добавлен питомцу!');
    }

    private function authorizeOwner(Pet $pet): void
    {
        if (! $pet->owner()->where('users.userID', Auth::id())->exists()) {
            abort(403, 'Доступ запрещен.');
        }
    }
}
