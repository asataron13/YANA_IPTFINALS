@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Reservation Requests</h1>
            <p class="text-muted mb-0">Review pending applications and generate gate passes for approved requests.</p>
        </div>
        <a href="{{ route('staff.verification.form') }}" class="btn btn-outline-primary">Verify QR</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Reservation #</th>
                        <th>Requester</th>
                        <th>Facility</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->reservation_number }}</td>
                            <td>{{ $reservation->user->name }}</td>
                            <td>{{ $reservation->facility->name }}</td>
                            <td>{{ $reservation->reservation_date->format('M d, Y') }}</td>
                            <td>@include('partials.status-badge', ['status' => $reservation->status])</td>
                            <td class="text-end"><a href="{{ route('staff.reservations.show', $reservation) }}" class="btn btn-sm btn-outline-primary">Review</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $reservations->links() }}
        </div>
    </div>
@endsection
