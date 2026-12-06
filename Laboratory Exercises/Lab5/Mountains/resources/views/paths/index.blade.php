@extends('layout')

@section('content')
    <h1>Paths</h1>

    <form method="GET" action="{{ route('paths.index') }}">
        <p>Filter by difficulty</p>
        <select name="search">
            <option value="All">All</option>
            @foreach(\App\Enums\PathDifficultyEnum::cases() as $difficulty)
                <option
                    value="{{$difficulty->value}}" {{ request('search') == $difficulty->value ? 'selected' : ''}}>{{$difficulty->value}}</option>
            @endforeach
        </select>
        <button type="submit">Search</button>
    </form>
    <br><br>

    <a href="{{ route('paths.create') }}">
        <button>Create Path</button>
    </a>

    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Difficulty</th>
            <th>Mountain</th>
            <th>Equipment</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($paths as $path)
            <tr>
                <td>{{ $path->name }}</td>
                <td>{{ $path->description }}</td>
                <td>{{ $path->difficulty }}</td>
                <td>
                    <a href="{{ route('mountains.show', $path->mountain->id) }}">
                        {{ $path->mountain->name }}
                    </a>
                </td>
                <td>{{ ucfirst($path->equipment) }}</td>
                <td>
                    <a href="{{ route('paths.show', $path->id) }}">View</a>
                    <a href="{{ route('paths.edit', $path->id) }}">Edit</a>

                    <form action="{{ route('paths.destroy', $path->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this path?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $paths->appends(request()->query())->links() }}
@endsection
