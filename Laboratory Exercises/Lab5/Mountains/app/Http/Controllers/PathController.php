<?php

namespace App\Http\Controllers;

use App\Http\Requests\Path\PathStoreRequest;
use App\Http\Requests\Path\PathUpdateRequest;
use App\Models\Mountain;
use App\Models\Path;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PathController extends Controller
{
    public function index(Request $request): View|Factory|Application
    {
        $paths = Path::query()
            ->with('mountain')
            ->when(
                $request->get('search') !== null && $request->get('search') !== 'All',
                fn($query) => $query->where('difficulty', $request->get('search'))
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('paths/index', compact('paths'));
    }

    public function create(): View|Factory|Application
    {
        $mountains = Mountain::query()
            ->get();

        return view('paths/create', compact('mountains'));
    }

    public function store(PathStoreRequest $request): RedirectResponse
    {
        Path::query()
            ->create($request->validated());

        return redirect()
            ->route('paths.index')
            ->with('success', 'Path created successfully.');
    }

    public function edit(Path $path): View|Factory|Application
    {
        $mountains = Mountain::query()
            ->get();

        return view('paths/edit', compact('path', 'mountains'));
    }

    public function update(PathUpdateRequest $request, Path $path): RedirectResponse
    {
        $path->update($request->validated());

        return redirect()
            ->route('paths.index')
            ->with('success', 'Path updated successfully.');
    }

    public function destroy(Path $path): RedirectResponse
    {
        $path->delete();

        return redirect()
            ->route('paths.index')
            ->with('success', 'Path deleted successfully.');
    }

    public function show(Path $path): View|Factory|Application
    {
        $path->loadMissing('mountain');

        return view('paths.show', compact('path'));
    }
}
