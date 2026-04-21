@extends('layouts.app')

@section('content')
    <div class="card hero-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-end gap-3">
                <div>
                    <h1 class="page-title h2 mb-2">Resident Dashboard</h1>
                    <p class="mb-0 text-white-50">Submit reservation requests, monitor status, and download approved gate passes.</p>
                </div>
                <a href="{{ route('resident.reservations.create') }}" class="btn btn-light">Create Request</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @foreach ($stats as $label => $value)
            <div class="col-md-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="stat-label">{{ $label }}</div>
                        <div class="stat-value">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <div class="card-header-clean">
                        <div>
                            <h2 class="section-title h5 mb-1">Recent Reservations</h2>
                            <p class="text-muted small mb-0">Latest requests and their current status.</p>
                        </div>
                        <a href="{{ route('resident.reservations.create') }}" class="btn btn-primary btn-sm">New Request</a>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Reservation #</th>
                                <th>Facility</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->reservation_number }}</td>
                                    <td>{{ $reservation->facility->name }}</td>
                                    <td>@include('partials.status-badge', ['status' => $reservation->status])</td>
                                    <td class="text-end"><a href="{{ route('resident.reservations.show', $reservation) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">No reservations yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <div class="card-header-clean">
                        <div>
                            <h2 class="section-title h5 mb-1">Available Facilities</h2>
                            <p class="text-muted small mb-0">Common barangay spaces and equipment ready for booking.</p>
                        </div>
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach ($facilities as $facility)
                            <li class="list-group-item px-0">
                                <div class="fw-semibold">{{ $facility->name }}</div>
                                <small class="text-muted">{{ $facility->category }} | Capacity: {{ $facility->capacity }}</small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
