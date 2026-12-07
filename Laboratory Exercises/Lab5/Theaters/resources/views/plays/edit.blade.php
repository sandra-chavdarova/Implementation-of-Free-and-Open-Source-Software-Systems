<h1>Edit Play</h1>

<form method="POST" action="{{ route('plays.update', $play) }}">
    @csrf
    @method('PUT')

    <div>
        <label for="title">Title:</label>
        <input type="text" name="title" id="title" value="{{ old('title', $play->title) }}">
        @error('title')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="description">Description:</label>
        <textarea type="date" name="description"
                  id="description">{{ old('description', $play->description) }}</textarea>
        @error('description')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="genre">Genre:</label>
        <select name="genre" id="genre">
            @foreach(\App\Enums\PlayGenreEnum::cases() as $genre)
                <option
                    value="{{ $genre->value }}" {{ old('status', $play->genre) == $genre->value ? 'selected' : '' }}>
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
            @foreach ($theaters as $theater)
                <option
                    value="{{ $theater->id }}" {{ old('theater_id', $play->theater_id) == $theater->id ? 'selected' : '' }}>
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
        <input type="number" name="duration" id="duration" value="{{ old('duration', $play->duration) }}" step="1">
        @error('duration')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Update Play</button>
</form>

<a href="{{ route('plays.index') }}">Back to Plays</a>
