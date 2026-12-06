<style>
    table {
        border-collapse: collapse;
        margin-top: 10px;
    }

    td, th, a, input {
        padding: 15px;
        text-align: center;
    }
</style>

<div>
    <h1>Apartments</h1>
    <a href="{{ route('apartments.create') }}">Add Apartment</a>

    @if($apartments->isEmpty())
        <p>No apartments found.</p>
    @else
        <table border="1">
            <thead>
            <tr>
                <th>Address</th>
                <th>City</th>
                <th>Area (m&sup2)</th>
                <th>Number of Rooms</th>
                <th>Monthly Rent</th>
                <th>Name of the Tenant</th>
                <th>Rent Start Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($apartments as $apartment)
                @php($revenue += $apartment->rent)
                <tr>
                    <td>{{ $apartment->address }}</td>
                    <td>{{ $apartment->city }}</td>
                    <td>{{ $apartment->area }}</td>
                    <td>{{ $apartment->rooms }}</td>
                    <td>{{ $apartment->rent }}</td>
                    <td>{{ $apartment->tenant ?? '-' }}</td>
                    <td>{{ $apartment->start_date ?? '-' }}</td>
                    <td>{{ $apartment->tenant ? 'Rented' : 'Free' }}</td>
                    <td>
                        <a href="{{ route('apartments.edit', $apartment->id) }}">Update</a>
                        <form action="{{ route('apartments.destroy', $apartment->id) }}" method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this apartment?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <p>Number of apartments: {{$total}}</p>
        <p>Total monthly revenue: {{$revenue}}</p>
    @endif
</div>
