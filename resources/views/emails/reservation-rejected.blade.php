<h2>Reservation Rejected</h2>
<p>Hello {{ $reservation->user->name }},</p>
<p>Your reservation request <strong>{{ $reservation->reservation_number }}</strong> has been rejected.</p>
<p>Remarks: {{ $reservation->remarks ?? 'No remarks provided.' }}</p>
