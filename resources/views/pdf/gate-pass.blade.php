<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; }
        .header { border-bottom: 2px solid #1d4ed8; margin-bottom: 20px; padding-bottom: 10px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid td { padding: 8px; border: 1px solid #cbd5e1; }
        .qr { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Facility Reservation Gate Pass</h1>
        <p>Pass Number: {{ $gatePass->pass_number }}</p>
    </div>
    <table class="grid">
        <tr><td>Reservation Number</td><td>{{ $gatePass->reservation->reservation_number }}</td></tr>
        <tr><td>Requester</td><td>{{ $gatePass->reservation->user->name }}</td></tr>
        <tr><td>Facility</td><td>{{ $gatePass->reservation->facility->name }}</td></tr>
        <tr><td>Date</td><td>{{ $gatePass->reservation->reservation_date->format('F d, Y') }}</td></tr>
        <tr><td>Time</td><td>{{ $gatePass->reservation->start_time }} - {{ $gatePass->reservation->end_time }}</td></tr>
        <tr><td>Status</td><td>{{ strtoupper($gatePass->reservation->status) }}</td></tr>
        <tr><td>Issued At</td><td>{{ optional($gatePass->issued_at)->format('F d, Y h:i A') }}</td></tr>
        <tr><td>Verification URL</td><td>{{ route('verification.show', $gatePass->verification_token) }}</td></tr>
    </table>
    <div class="qr">
        {!! $gatePass->qr_code !!}
    </div>
</body>
</html>
