@extends('layout')

@section('content')
    <h1>Plays</h1>

    <form method="GET" action="{{ route('plays.index') }}">
        <label for="search">Filter by Title:</label>
        <input type="text" name="search" id="search" placeholder="Enter title..." value="{{request('search')}}">
        <button type="submit">Search</button>
    </form>

    <a href="{{ route('plays.create') }}">
        <button>Create Play</button>
    </a>

    <table border="1">
        <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Genre</th>
            <th>Theater</th>
            <th>Duration (minutes)</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($plays as $play)
            <tr>
                <td>{{ $play->title }}</td>
                <td>{{ $play->description }}</td>
                <td>{{ $play->genre }}</td>
                <td>
                    <a href="{{ route('theaters.show', $play->theater->id) }}">
                        {{ $play->theater->name }}
                    </a>
                </td>
                <td>{{ $play->duration }}</td>
                <td>
                    <a href="{{ route('plays.show', $play->id) }}">View</a>
                    <a href="{{ route('plays.edit', $play->id) }}">Edit</a>

                    <form action="{{ route('plays.destroy', $play->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this play?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $plays->appends(request()->query())->links() }}
@endsection
