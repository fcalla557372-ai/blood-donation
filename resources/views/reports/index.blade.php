<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Blood Reports</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Summary Cards --}}
            <h3>Dashboard Summary</h3>
            <table border="1" width="50%">
                <tr><th>Total Donation Records</th><td>{{ $total }}</td></tr>
                <tr><th>Total Available Bags</th><td>{{ $available }}</td></tr>
                <tr><th>Total Used Bags</th><td>{{ $used }}</td></tr>
                <tr><th>Total Expired Bags</th><td>{{ $expired }}</td></tr>
            </table>

            <br>

            {{-- Blood Type Summary Table --}}
            <h3>Blood Type Summary</h3>
            <table border="1" width="100%">
                <tr>
                    <th>Blood Type</th>
                    <th>Total Bags</th>
                    <th>Available</th>
                    <th>Used</th>
                    <th>Expired</th>
                </tr>
                @foreach($byType as $row)
                <tr>
                    <td>{{ $row->blood_type }}</td>
                    <td>{{ $row->total }}</td>
                    <td>{{ $row->available }}</td>
                    <td>{{ $row->used }}</td>
                    <td>{{ $row->expired }}</td>
                </tr>
                @endforeach
            </table>

            <br>

            {{-- Export Buttons --}}
            <a href="{{ route('reports.pdf') }}">Export PDF</a>

        </div>
    </div>
</x-app-layout>