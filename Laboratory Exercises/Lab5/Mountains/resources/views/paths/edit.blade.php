<h1>Edit Path</h1>

<form method="POST" action="{{ route('paths.update', $path) }}">
    @csrf
    @method('PUT')

    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="{{ old('name', $path->name) }}">
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="description">Description:</label>
        <input type="text" name="description" id="description" value="{{ old('description', $path->description) }}">
        @error('description')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="difficulty">Difficulty:</label>
        <select name="difficulty" id="difficulty">
            @foreach(\App\Enums\PathDifficultyEnum::cases() as $difficulty)
                <option value="{{ $difficulty->value }}" {{ old('difficulty', $path->difficulty) == $difficulty->value ? 'selected' : '' }}>
                    {{ ucfirst($difficulty->value) }}
                </option>
            @endforeach
        </select>
        @error('difficulty')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="mountain_id">Mountain:</label>
        <select name="mountain_id" id="mountain_id">
            @foreach ($mountains as $mountain)
                <option value="{{ $mountain->id }}" {{ old('mountain_id', $path->mountain_id) == $mountain->id ? 'selected' : '' }}>
                    {{ $mountain->name }}
                </option>
            @endforeach
        </select>
        @error('mountain_id')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="equipment">Equipment:</label>
        <input type="text" name="equipment" id="equipment" value="{{ old('equipment', $path->equipment) }}">
        @error('equipment')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Update Path</button>
</form>

<a href="{{ route('paths.index') }}">Back to Path</a>
