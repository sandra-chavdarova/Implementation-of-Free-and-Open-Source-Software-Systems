<h1>Create New Path</h1>

<form method="POST" action="{{ route('paths.store') }}">
    @csrf

    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}">
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    <br>

    <div>
        <label for="description">Description:</label>
        <input type="text" name="description" id="description" value="{{ old('description') }}">
        @error('description')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    <br>

    <div>
        <label for="difficulty">Difficulty:</label>
        <select name="difficulty" id="difficulty">
            @foreach(\App\Enums\PathDifficultyEnum::cases() as $difficulty)
                <option
                    value="{{ $difficulty->value }}" {{ old('difficulty') == $difficulty->value ? 'selected' : '' }}>
                    {{ ucfirst($difficulty->value) }}
                </option>
            @endforeach
        </select>
        @error('difficulty')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    <br>

    <div>
        <label for="mountain_id">Mountain:</label>
        <select name="mountain_id" id="mountain_id">
            <option value="">Select Mountain</option>
            @foreach ($mountains as $mountain)
                <option value="{{ $mountain->id }}" {{ old('mountain_id') == $mountain->id ? 'selected' : '' }}>
                    {{ $mountain->name }}
                </option>
            @endforeach
        </select>
        @error('mountain_id')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    <br>

    <div>
        <label for="equipment">Equipment:</label>
        <input type="text" name="equipment" id="equipment" value="{{ old('equipment') }}">
        @error('equipment')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    <br>

    <button type="submit">Create Path</button>
</form>

<a href="{{ route('paths.index') }}">Back to Paths</a>
