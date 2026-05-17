<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Blood Record</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('bloods.store') }}">
                @csrf

                <label>Donor Name</label><br>
                <input type="text" name="donor_name"><br><br>

                <label>Blood Type</label><br>
                <select name="blood_type">
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>O+</option>
                    <option>O-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                </select><br><br>

                <label>Quantity (bags)</label><br>
                <input type="number" name="quantity"><br><br>

                <label>Status</label><br>
                <select name="status">
                    <option>available</option>
                    <option>used</option>
                    <option>expired</option>
                </select><br><br>

                <label>Donation Date</label><br>
                <input type="date" name="donation_date"><br><br>

                <button type="submit">Save Record</button>
            </form>

        </div>
    </div>
</x-app-layout>