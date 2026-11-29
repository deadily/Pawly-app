<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'breed' => 'required|string|max:255',
            'type_id' => 'required|exists:types,id',
            'date_of_birth' => 'required|date',
            'pet_avatar_url' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('pet_avatar_url')) {
            $path = $request->file('pet_avatar_url')->store('pets/avatars', 'public');
            $validated['pet_avatar_url'] = '/storage/' . $path;
        }

        $pet = Auth::user()->User::pets()->create($validated);

        if (Auth::check()) {
            \App\Models\User::find(Auth::id())->pets()->attach($pet->id);
        }

        return redirect()->route('pets.index')
                         ->with('success', 'Питомец успешно добавлен!');
    }

    public function show(Pet $pet)
    {
        $pet->load(['type', 'photos', 'things']);
        return view('pets.show', compact('pet'));
    }
}