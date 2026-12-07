<?php

namespace App\Http\Controllers;

use App\Http\Requests\Play\PlayStoreRequest;
use App\Http\Requests\Play\PlayUpdateRequest;
use App\Models\Play;
use App\Models\Theater;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;

class PlayController extends Controller
{
    public function index(Request $request): View|Factory|Application
    {
        $plays = Play::query()
            ->with('theater')
            ->when(
                $request->get('search') !== null,
                fn($query) => $query->where('title', 'like', '%' . $request->get('search') . '%')
            )
            ->orderBy('title', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('plays/index', compact('plays'));
    }

    public function create(): View|Factory|Application
    {
        $theaters = Theater::query()
            ->get();

        return view('plays/create', compact('theaters'));
    }

    public function store(PlayStoreRequest $request): RedirectResponse
    {
        Play::query()
            ->create($request->validated());

        return redirect()
            ->route('plays.index')
            ->with('success', 'Play created successfully.');
    }

    public function edit(Play $play): View|Factory|Application
    {
        $theaters = Theater::query()
            ->get();

        return view('plays/edit', compact('play', 'theaters'));
    }

    public function update(PlayUpdateRequest $request, Play $play): RedirectResponse
    {
        $play->update($request->validated());

        return redirect()
            ->route('plays.index')
            ->with('success', 'Play updated successfully.');
    }

    public function destroy(Play $play): RedirectResponse
    {
        $play->delete();

        return redirect()
            ->route('plays.index')
            ->with('success', 'Play deleted successfully.');
    }

    public function show(Play $play): View|Factory|Application
    {
        $play->loadMissing('theater');

        return view('plays.show', compact('play'));
    }
}
