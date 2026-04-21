<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td, th { border: 1px solid #cbd5e1; padding: 8px; }
    </style>
</head>
<body>
    <h1>Reservation Slip</h1>
    <p>Reservation Number: {{ $reservation->reservation_number }}</p>
    <table>
        <tr><td>Requester</td><td>{{ $reservation->user->name }}</td></tr>
        <tr><td>Facility</td><td>{{ $reservation->facility->name }}</td></tr>
        <tr><td>Purpose</td><td>{{ $reservation->purpose }}</td></tr>
        <tr><td>Date</td><td>{{ $reservation->reservation_date->format('F d, Y') }}</td></tr>
        <tr><td>Time</td><td>{{ $reservation->start_time }} - {{ $reservation->end_time }}</td></tr>
        <tr><td>Status</td><td>{{ strtoupper($reservation->status) }}</td></tr>
        <tr><td>Remarks</td><td>{{ $reservation->remarks ?? 'No remarks yet.' }}</td></tr>
    </table>
</body>
</html>
