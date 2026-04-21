<h2>Gate Pass Ready</h2>
<p>Hello {{ $reservation->user->name }},</p>
<p>Your gate pass for reservation <strong>{{ $reservation->reservation_number }}</strong> is now ready for download.</p>
<p>Open your resident dashboard to preview or download the gate pass.</p>
@if($reservation->gatePass)
    <p>Verification link: {{ route('verification.show', $reservation->gatePass->verification_token) }}</p>
@endif
