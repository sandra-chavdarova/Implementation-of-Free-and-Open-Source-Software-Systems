@extends('layout')

@section('content')
    <h1>{{ $theater->name }}'s Details</h1>

    <table border="1">
        <tr>
            <th>Name</th>
            <td>{{ $theater->name }}</td>
        </tr>
    </table>

    <h2>Plays</h2>
    <p>Total number of plays: {{$total}}</p>
    <table border="1">
        <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Genre</th>
            <th>Duration (minutes)</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($theater->plays as $play)
            <tr>
                <td>
                    <a href="{{ route('plays.show', $play->id) }}">
                        {{ $play->title }}
                    </a>
                </td>
                <td>{{ $play->description }}</td>
                <td>{{ $play->genre }}</td>
                <td>{{ $play->duration }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('theaters.index') }}">Back to Theaters</a>
@endsection
