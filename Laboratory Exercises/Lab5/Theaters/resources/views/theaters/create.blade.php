<h1>Create New Theater</h1>


<form action="{{ route('theaters.store') }}" method="POST">
    @csrf
    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <button type="submit">Create Theater</button>
    </div>
</form>

<a href="{{ route('theaters.index') }}">Back to Theaters</a>
