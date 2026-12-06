<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ApartmentController extends Controller
{
    public function index()
    {
        $apartments = Apartment::all();
        $total = count($apartments);
        $revenue = 0;

        return view('apartments/index', compact('apartments', 'total', 'revenue'));
    }

    public function create()
    {
        return view('apartments/create');
    }

    public function store(Request $request): RedirectResponse
    {
        Apartment::query()->create($request->all());

        return redirect()->route('apartments.index');
    }

    public function edit(Apartment $apartment)
    {
        return view('apartments/edit', compact('apartment'));
    }

    public function update(Request $request, Apartment $apartment): RedirectResponse
    {
        $apartment->update($request->all());

        return redirect()->route('apartments.index');
    }

    public function destroy(Apartment $apartment): RedirectResponse
    {
        $apartment->delete();

        return redirect()->route('apartments.index');
    }
}
