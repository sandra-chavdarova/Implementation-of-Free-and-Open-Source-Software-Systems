<h1>Play Details</h1>

<div>
    <strong>Title:</strong> {{ $play->title }}
</div>

<div>
    <strong>Description:</strong> {{ $play->description }}
</div>

<div>
    <strong>Genre:</strong> {{ $play->genre }}
</div>

<div>
    <strong>Theater:</strong>
    <a href="{{ route('theaters.show', $play->theater->id) }}">
        {{ $play->theater->name }}
    </a>
</div>

<div>
    <strong>Duration:</strong> {{ $play->duration }} minutes
</div>

<a href="{{ route('plays.index') }}">Back to Plays</a>
