<h1>Create Pet</h1>

<form action="{{ route('pets.store') }}" method="POST">
    @csrf

    <label for="name">Pet Name:</label><br>
    <input type="text" id="name" name="name" required><br><br>

    <label for="type">Type:</label><br>
    <select id="type" name="type" required>
        <option value="Dog">Dog</option>
        <option value="Cat">Cat</option>
        <option value="Bird">Bird</option>
        <option value="Other">Other</option>
    </select><br><br>

    <label for="race">Race:</label><br>
    <input type="text" id="race" name="race"><br><br>

    <label for="date_of_birth">Date of Birth:</label><br>
    <input type="date" id="date_of_birth" name="date_of_birth" required><br><br>

    <label for="name_of_owner">Name of the Owner:</label><br>
    <input type="text" id="name_of_owner" name="name_of_owner" required><br><br>

    <label for="phone_number">Phone number:</label><br>
    <input type="text" id="phone_number" name="phone_number" required><br><br>

    <label for="date_of_next_vaccination">Date of the Next Vaccination:</label><br>
    <input type="date" id="date_of_next_vaccination" name="date_of_next_vaccination"><br><br>

    <button type="submit">Create Pet</button>
</form>
