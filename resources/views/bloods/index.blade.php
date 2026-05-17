<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Manage Blood</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('bloods.create') }}">Add New Record</a>

            <table border="1" width="100%">
                <tr>
                    <th>Donor Name</th>
                    <th>Blood Type</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Donation Date</th>
                    <th>Actions</th>
                </tr>
                @foreach($bloods as $blood)
                <tr>
                    <td>{{ $blood->donor_name }}</td>
                    <td>{{ $blood->blood_type }}</td>
                    <td>{{ $blood->quantity }}</td>
                    <td>{{ $blood->status }}</td>
                    <td>{{ $blood->donation_date }}</td>
                    <td>
                        <a href="{{ route('bloods.edit', $blood->id) }}">Edit</a>
                        <form method="POST" action="{{ route('bloods.destroy', $blood->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>

        </div>
    </div>
</x-app-layout>