<h1>Edit Apartment</h1>

<form action="{{ route('apartments.update', $apartment->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="address">Address:</label><br>
    <input type="text" id="address" name="address" required value="{{ $apartment->address }}"><br><br>

    <label for="city">City:</label><br>
    <input type="text" id="city" name="city" required value="{{ $apartment->city }}"><br><br>

    <label for="area">Area (m&sup2):</label><br>
    <input type="number" id="area" name="area" min="1" required value="{{ $apartment->area }}"><br><br>

    <label for="rooms">Number of rooms:</label><br>
    <input type="number" id="rooms" name="rooms" min="1" required value="{{ $apartment->rooms }}"><br><br>

    <label for="rent">Monthly Rent:</label><br>
    <input type="number" id="rent" name="rent" min="1" required value="{{ $apartment->rent }}"><br><br>

    <label for="tenant">Name of the Tenant:</label><br>
    <input type="text" id="tenant" name="tenant" value="{{ $apartment->tenant }}"><br><br>

    <label for="start_date">Rent Start Date:</label><br>
    <input type="date" id="start_date" name="start_date" value="{{ $apartment->start_date }}"><br><br>

    <button type="submit">Update Apartment</button>
</form>
