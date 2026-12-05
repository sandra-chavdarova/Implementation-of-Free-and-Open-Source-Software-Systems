<h1>Edit Pet</h1>

<form action="{{ route('pets.update', $pet->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Pet Name:</label><br>
    <input type="text" id="name" name="name" value="{{ $pet->name }}" required><br><br>

    <label for="type">Type:</label><br>
    <select id="type" name="type" required>
        <option value="Dog" {{$pet->type == 'Dog' ? 'selected' : ''}}>Dog</option>
        <option value="Cat" {{$pet->type == 'Cat' ? 'selected' : ''}}>Cat</option>
        <option value="Bird" {{$pet->type == 'Bird' ? 'selected' : ''}}>Bird</option>
        <option value="Other" {{$pet->type == 'Other' ? 'selected' : ''}}>Other</option>
    </select><br><br>

    <label for="race">Race:</label><br>
    <input type="text" id="race" name="race" value="{{ $pet->race }}"><br><br>

    <label for="date_of_birth">Date of Birth:</label><br>
    <input type="date" id="date_of_birth" name="date_of_birth" required value="{{ $pet->date_of_birth }}"><br><br>

    <label for="name_of_owner">Name of the Owner:</label><br>
    <input type="text" id="name_of_owner" name="name_of_owner" required value="{{ $pet->name_of_owner }}"><br><br>

    <label for="phone_number">Phone number:</label><br>
    <input type="text" id="phone_number" name="phone_number" required value="{{ $pet->phone_number }}"><br><br>

    <label for="date_of_next_vaccination">Date of the Next Vaccination:</label><br>
    <input type="date" id="date_of_next_vaccination" name="date_of_next_vaccination" value="{{ $pet->date_of_next_vaccination }}"><br><br>

    <button type="submit">Update Pet</button>
</form>
