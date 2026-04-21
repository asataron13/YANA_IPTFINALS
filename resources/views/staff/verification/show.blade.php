@extends('layouts.app')

@section('content')
    <div class="card mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">Gate Pass Verification</h1>
                    <p class="text-muted mb-0">Verification result for {{ $gatePass->pass_number }}</p>
                </div>
                @include('partials.status-badge', ['status' => $gatePass->reservation->status])
            </div>

            <div class="row gy-3">
                <div class="col-md-6"><strong>Reservation Number</strong><div>{{ $gatePass->reservation->reservation_number }}</div></div>
                <div class="col-md-6"><strong>Requester</strong><div>{{ $gatePass->reservation->user->name }}</div></div>
                <div class="col-md-6"><strong>Facility</strong><div>{{ $gatePass->reservation->facility->name }}</div></div>
                <div class="col-md-6"><strong>Date</strong><div>{{ $gatePass->reservation->reservation_date->format('F d, Y') }}</div></div>
                <div class="col-md-6"><strong>Time</strong><div>{{ $gatePass->reservation->start_time }} - {{ $gatePass->reservation->end_time }}</div></div>
                <div class="col-md-6"><strong>Validity</strong><div>{{ $gatePass->reservation->status === 'approved' ? 'Valid gate pass' : 'Not valid for entry' }}</div></div>
            </div>

            <div class="alert alert-info mt-4 mb-0">
                Token: {{ $gatePass->verification_token }}
            </div>
        </div>
    </div>
@endsection
