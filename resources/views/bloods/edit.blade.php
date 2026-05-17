<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Blood Record</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('bloods.update', $blood->id) }}">
                @csrf
                @method('PUT')

                <label>Donor Name</label><br>
                <input type="text" name="donor_name" value="{{ $blood->donor_name }}"><br><br>

                <label>Blood Type</label><br>
                <select name="blood_type">
                    @foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $type)
                        <option {{ $blood->blood_type == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select><br><br>

                <label>Quantity (bags)</label><br>
                <input type="number" name="quantity" value="{{ $blood->quantity }}"><br><br>

                <label>Status</label><br>
                <select name="status">
                    @foreach(['available','used','expired'] as $s)
                        <option {{ $blood->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select><br><br>

                <label>Donation Date</label><br>
                <input type="date" name="donation_date" value="{{ $blood->donation_date }}"><br><br>

                <button type="submit">Update Record</button>
            </form>

        </div>
    </div>
</x-app-layout>