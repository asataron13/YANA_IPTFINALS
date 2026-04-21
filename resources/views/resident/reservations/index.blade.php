@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">My Reservations</h1>
            <p class="text-muted mb-0">Track all submitted requests and download approved gate passes.</p>
        </div>
        <a href="{{ route('resident.reservations.create') }}" class="btn btn-primary">Create Reservation</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Reservation #</th>
                        <th>Facility</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->reservation_number }}</td>
                            <td>{{ $reservation->facility->name }}</td>
                            <td>{{ $reservation->reservation_date->format('M d, Y') }}</td>
                            <td>{{ $reservation->start_time }} - {{ $reservation->end_time }}</td>
                            <td>@include('partials.status-badge', ['status' => $reservation->status])</td>
                            <td class="text-end"><a href="{{ route('resident.reservations.show', $reservation) }}" class="btn btn-sm btn-outline-primary">Details</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $reservations->links() }}
        </div>
    </div>
@endsection
