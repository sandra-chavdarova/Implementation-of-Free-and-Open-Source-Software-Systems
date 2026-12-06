<h1>Edit Mountain</h1>

<form action="{{ route('mountains.update', $mountain->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $mountain->name) }}">
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div><br>

    <div>
        <button type="submit">Update Mountain</button>
    </div>
</form>

<a href="{{ route('mountains.index') }}">Back to Mountains</a>
