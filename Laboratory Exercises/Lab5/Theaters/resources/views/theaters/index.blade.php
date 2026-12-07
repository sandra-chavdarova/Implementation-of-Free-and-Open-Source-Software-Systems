@extends('layout')

@section('content')
    <h1>Theaters</h1>

    <form method="GET" action="{{ route('theaters.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search...">
        <button type="submit">Search</button>
    </form>

    <a href="{{ route('theaters.create') }}">
        <button>Create Theater</button>
    </a>

    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($theaters as $theater)
            <tr>
                <td>{{ $theater->name }}</td>
                <td>
                    <a href="{{ route('theaters.show', $theater->id) }}">View</a>

                    <a href="{{ route('theaters.edit', $theater->id) }}">Edit</a>

                    <form action="{{ route('theaters.destroy', $theater->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this theater?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div>
        {{ $theaters->links() }}
    </div>
@endsection
