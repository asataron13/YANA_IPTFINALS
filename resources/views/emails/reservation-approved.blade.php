<h2>Reservation Approved</h2>
<p>Hello {{ $reservation->user->name }},</p>
<p>Your reservation request <strong>{{ $reservation->reservation_number }}</strong> for <strong>{{ $reservation->facility->name }}</strong> has been approved.</p>
<p>Date: {{ $reservation->reservation_date->format('F d, Y') }}</p>
<p>Time: {{ $reservation->start_time }} - {{ $reservation->end_time }}</p>
<p>You will receive another email once the gate pass is ready.</p>
