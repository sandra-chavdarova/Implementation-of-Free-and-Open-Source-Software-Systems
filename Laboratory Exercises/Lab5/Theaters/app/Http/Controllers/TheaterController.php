<?php

namespace App\Http\Controllers;

use App\Http\Requests\Theater\TheaterStoreRequest;
use App\Http\Requests\Theater\TheaterUpdateRequest;
use App\Models\Theater;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;

class TheaterController extends Controller
{
    public function index(Request $request): View|Factory|Application
    {
        $theaters = Theater::query()
            ->paginate(10);

        return view('theaters/index', compact('theaters'));
    }

    public function create(): View|Factory|Application
    {
        return view('theaters/create');
    }

    public function store(TheaterStoreRequest $request): RedirectResponse
    {
        Theater::query()
            ->create($request->validated());

        return redirect()
            ->route('theaters.index')
            ->with('success', 'Theater created successfully.');
    }

    public function edit(Theater $theater): View|Factory|Application
    {
        return view('theaters/edit', compact('theater'));
    }

    public function update(TheaterUpdateRequest $request, Theater $theater): RedirectResponse
    {
        $theater->update($request->validated());

        return redirect()
            ->route('theaters.index')
            ->with('success', 'Theater updated successfully.');
    }

    public function show(Theater $theater): View|Factory|Application
    {
        $theater->loadMissing('plays');
        $total = $theater->plays->count();

        return view('theaters/show', compact('theater', 'total'));
    }

    public function destroy(Theater $theater): RedirectResponse
    {
        $theater->plays()->delete();

        $theater->delete();

        return redirect()
            ->route('theaters.index')
            ->with('success', 'Theater deleted successfully.');
    }
}
