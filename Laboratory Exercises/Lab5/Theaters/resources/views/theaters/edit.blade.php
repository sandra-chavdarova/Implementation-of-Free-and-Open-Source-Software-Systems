<h1>Edit Theater</h1>

<form action="{{ route('theaters.update', $theater->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $theater->name) }}">
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <button type="submit">Update Theater</button>
    </div>
</form>

<a href="{{ route('theaters.index') }}">Back to Theaters</a>
