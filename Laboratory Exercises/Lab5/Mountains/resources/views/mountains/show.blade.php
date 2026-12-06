@extends('layout')

@section('content')
    <h1>{{ $mountain->name }}'s Details</h1>

    <table border="1">
        <tr>
            <th>Name</th>
            <td>{{ $mountain->name }}</td>
        </tr>
    </table>

    <h2>Paths</h2>
    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Difficulty</th>
            <th>Equipment</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($mountain->paths as $path)
            <tr>
                <td>
                    <a href="{{ route('paths.show', $path->id) }}">
                        {{ $path->name }}
                    </a>
                </td>
                <td>{{ $path->description }}</td>
                <td>{{ $path->difficulty }}</td>
                <td>{{ $path->equipment }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('mountains.index') }}">Back to Mountains</a>
@endsection
