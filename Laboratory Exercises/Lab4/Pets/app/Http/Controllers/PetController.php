<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use function PHPUnit\Framework\countOf;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::all();
        $total = $pets->count();
        $count = 0;
//        $count = $pets->whereNull('date_of_next_vaccination')->count();

        return view('pets/index', compact('pets', 'total', 'count'));
    }

    public function create()
    {
        return view('pets/create');
    }

    public function store(Request $request): RedirectResponse
    {
        Pet::query()->create($request->all());

        return redirect()->route('pets.index');
    }

    public function edit(Pet $pet)
    {
        return view('pets/edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet): RedirectResponse
    {
        $pet->update($request->all());

        return redirect()->route('pets.index');
    }

    public function destroy(Pet $pet): RedirectResponse
    {
        $pet->delete();

        return redirect()->route('pets.index');
    }
}
