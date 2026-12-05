<style>
    th, td, form, a {
        padding: 8px;
    }
</style>
<div>
    <h1>Pets</h1>
    <a href="{{ route('pets.create') }}">Add Pet</a>

    @if($pets->isEmpty())
        <p>No pets found.</p>
    @else
        <table border="1" style="border-collapse: collapse">
            <thead>
            <tr>
                <th>Pet Name</th>
                <th>Type</th>
                <th>Race</th>
                <th>Date of Birth</th>
                <th>Name of the owner</th>
                <th>Phone Number</th>
                <th>Date of Next Vaccination</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($pets as $pet)
                @if($pet->date_of_next_vaccination == null)
                    @php($count++)
                @endif
                <tr>
                    <td>{{ $pet->name }}</td>
                    <td>{{ $pet->type }}</td>
                    <td>{{ $pet->race ?? '-' }}</td>
                    <td>{{ $pet->date_of_birth }}</td>
                    <td>{{ $pet->name_of_owner }}</td>
                    <td>{{ $pet->phone_number }}</td>
                    <td>{{ $pet->date_of_next_vaccination ?? 'Appointment has not been made' }}</td>
                    <td>
                        <a href="{{ route('pets.edit', $pet->id) }}">Update</a>
                        <form action="{{ route('pets.destroy', $pet->id) }}" method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this pet?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
    <p>Total number of pets: {{$total}}</p>
    <p>Number of pets that don't have a vaccination appointment: {{$count}}</p>
</div>
