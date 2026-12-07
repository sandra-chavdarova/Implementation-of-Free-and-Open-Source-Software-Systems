<h1>Create New Play</h1>

<form method="POST" action="{{ route('plays.store') }}">
    @csrf

    <div>
        <label for="title">Title:</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}">
        @error('title')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="description">Description:</label>
        <textarea type="text" name="description" id="description"> {{ old('description') }}</textarea>
        @error('description')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="genre">Genre:</label>
        <select name="genre" id="genre">
            @foreach(\App\Enums\PlayGenreEnum::cases() as $genre)
                <option value="{{ $genre->value }}" {{ old('status') == $genre->value ? 'selected' : '' }}>
                    {{ ucfirst($genre->value) }}
                </option>
            @endforeach
        </select>
        @error('status')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="theater_id">Theater:</label>
        <select name="theater_id" id="theater_id">
            <option value="">Select Theater</option>
            @foreach ($theaters as $theater)
                <option value="{{ $theater->id }}" {{ old('theater_id') == $theater->id ? 'selected' : '' }}>
                    {{ $theater->name }}
                </option>
            @endforeach
        </select>
        @error('theater_id')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="duration">Duration:</label>
        <input type="number" name="duration" id="duration" value="{{ old('duration') }}" step="1">
        @error('duration')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Create Play</button>
</form>

<a href="{{ route('plays.index') }}">Back to Plays</a>
