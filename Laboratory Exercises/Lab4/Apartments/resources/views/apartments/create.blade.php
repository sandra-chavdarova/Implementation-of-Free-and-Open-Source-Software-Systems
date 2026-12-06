<h1>Create Apartment</h1>

<form action="{{ route('apartments.store') }}" method="POST">
    @csrf

    <label for="address">Address:</label><br>
    <input type="text" id="address" name="address" required><br><br>

    <label for="city">City:</label><br>
    <input type="text" id="city" name="city" required><br><br>

    <label for="area">Area (m&sup2):</label><br>
    <input type="number" id="area" name="area" min="1" required><br><br>

    <label for="rooms">Number of rooms:</label><br>
    <input type="number" id="rooms" name="rooms" min="1" required><br><br>

    <label for="rent">Monthly Rent:</label><br>
    <input type="number" id="rent" name="rent" min="1" required><br><br>

    <label for="tenant">Name of the Tenant:</label><br>
    <input type="text" id="tenant" name="tenant"><br><br>

    <label for="start_date">Rent Start Date:</label><br>
    <input type="date" id="start_date" name="start_date"><br><br>

    <button type="submit">Create Apartment</button>
</form>
