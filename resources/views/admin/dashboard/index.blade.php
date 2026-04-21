@extends('layouts.app')

@section('content')
    <div class="card hero-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-end gap-3">
                <div>
                    <h1 class="page-title h2 mb-2">Admin Dashboard</h1>
                    <p class="mb-0 text-white-50">Manage users, facilities, reports, and overall reservation activity.</p>
                </div>
                <div class="soft-chip">System overview</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @foreach ($stats as $label => $value)
            <div class="col-md-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="stat-label">{{ str_replace('_', ' ', $label) }}</div>
                        <div class="stat-value">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="section-title h5">Most Reserved Facility</h2>
                    <p class="display-6 fw-bold mb-1">{{ $mostReservedFacility?->name ?? 'No data yet' }}</p>
                    <p class="text-muted mb-0">{{ $mostReservedFacility?->total ?? 0 }} reservations recorded.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="section-title h5">Top Users</h2>
                    <ul class="list-group list-group-flush">
                        @forelse ($topUsers as $user)
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span>{{ $user->name }}</span>
                                <span class="badge rounded-pill text-bg-primary">{{ $user->total }}</span>
                            </li>
                        @empty
                            <li class="list-group-item px-0">No reservations yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="card-header-clean">
                <div>
                    <h2 class="section-title h5 mb-1">Facility Usage by Month</h2>
                    <p class="text-muted small mb-0">Simple summary of reservation volume over time.</p>
                </div>
            </div>
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Total Reservations</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usageByMonth as $row)
                        <tr>
                            <td>{{ $row->month }}</td>
                            <td>{{ $row->total }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">No data yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
