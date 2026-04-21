<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        td, th { border: 1px solid #cbd5e1; padding: 6px; }
    </style>
</head>
<body>
    <h1>Reservation Summary Report</h1>
    <p>Generated at: {{ $generatedAt->format('F d, Y h:i A') }}</p>
    <p>Total: {{ $summary['total'] }} | Approved: {{ $summary['approved'] }} | Rejected: {{ $summary['rejected'] }} | Pending: {{ $summary['pending'] }}</p>
    <table>
        <thead>
            <tr>
                <th>Reservation #</th>
                <th>User</th>
                <th>Facility</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->reservation_number }}</td>
                    <td>{{ $reservation->user->name }}</td>
                    <td>{{ $reservation->facility->name }}</td>
                    <td>{{ $reservation->reservation_date->format('Y-m-d') }}</td>
                    <td>{{ strtoupper($reservation->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
