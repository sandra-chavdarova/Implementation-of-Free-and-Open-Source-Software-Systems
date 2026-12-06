<h1>Create New Mountain</h1>


<form action="{{ route('mountains.store') }}" method="POST">
    @csrf
    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <button type="submit">Create Mountain</button>
    </div>
</form>

<a href="{{ route('mountains.index') }}">Back to Mountains</a>
