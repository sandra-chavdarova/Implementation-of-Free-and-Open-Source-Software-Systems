@extends('layout')

@section('content')
    <h1>Mountains</h1>

    <a href="{{ route('mountains.create') }}">
        <button>Create Mountain</button>
    </a>

    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($mountains as $mountain)
            <tr>
                <td>{{ $mountain->name }}</td>
                <td>
                    <a href="{{ route('mountains.show', $mountain->id) }}">View</a>

                    <a href="{{ route('mountains.edit', $mountain->id) }}">Edit</a>

                    <form action="{{ route('mountains.destroy', $mountain->id) }}" method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this mountain?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div>
        {{ $mountains->links() }}
    </div>
@endsection
