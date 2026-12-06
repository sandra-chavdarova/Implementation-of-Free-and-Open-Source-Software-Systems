<h1>Path Details</h1>

<h2>
    <strong> {{ $path->name }}' Details</strong>
</h2>

<div>
    <strong>Mountain:</strong>
    <a href="{{ route('mountains.show', $path->mountain->id) }}">
        {{ $path->mountain->name }}
    </a>
</div>
<br>

<div>
    <strong>Description:</strong> {{ $path->description }}
</div>
<br>

<div>
    <strong>Difficulty:</strong> {{ $path->difficulty }}
</div>
<br>

<div>
    <strong>Equipment:</strong> {{ ucfirst($path->equipment) }}
</div>
<br>

<a href="{{ route('paths.index') }}">Back to Paths</a>
