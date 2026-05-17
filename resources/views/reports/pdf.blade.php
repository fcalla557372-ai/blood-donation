<!DOCTYPE html>
<html>
<head>
    <title>Blood Donation Report</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px 10px; text-align: left; }
        th { background-color: #f0f0f0; }
        .date { text-align: right; font-size: 12px; color: #555; }
    </style>
</head>
<body>

    <h2>Blood Donation Report</h2>
    <p class="date">Date generated: {{ date('F d, Y') }}</p>

    <table>
        <tr>
            <th>Donor Name</th>
            <th>Blood Type</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Donation Date</th>
        </tr>
        @foreach($bloods as $blood)
        <tr>
            <td>{{ $blood->donor_name }}</td>
            <td>{{ $blood->blood_type }}</td>
            <td>{{ $blood->quantity }}</td>
            <td>{{ $blood->status }}</td>
            <td>{{ $blood->donation_date }}</td>
        </tr>
        @endforeach
    </table>

</body>
</html>