@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Reservation Reports</h1>
            <p class="text-muted mb-0">Dashboard queries and printable summaries for the mini-capstone.</p>
        </div>
        <a href="{{ route('admin.reports.pdf') }}" class="btn btn-outline-primary">Export PDF</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card"><div class="card-body"><h2 class="h6">Approved vs Rejected</h2><p class="mb-1">Approved: {{ $statusTotals['approved'] ?? 0 }}</p><p class="mb-0">Rejected: {{ $statusTotals['rejected'] ?? 0 }}</p></div></div>
        </div>
        <div class="col-lg-4">
            <div class="card"><div class="card-body"><h2 class="h6">Most Reserved Facility</h2><p class="mb-0">{{ $mostReservedFacility?->name ?? 'No data yet' }} ({{ $mostReservedFacility?->total ?? 0 }})</p></div></div>
        </div>
        <div class="col-lg-4">
            <div class="card"><div class="card-body"><h2 class="h6">Average Approval Time</h2><p class="mb-0">{{ number_format((float) $averageApprovalTime, 2) }} hours</p></div></div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card"><div class="card-body">
                <h2 class="h5">Daily Reservations</h2>
                <table class="table">
                    <thead><tr><th>Date</th><th>Total</th></tr></thead>
                    <tbody>@forelse($dailyReservations as $row)<tr><td>{{ $row->reservation_date }}</td><td>{{ $row->total }}</td></tr>@empty<tr><td colspan="2">No records</td></tr>@endforelse</tbody>
                </table>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card"><div class="card-body">
                <h2 class="h5">Monthly Reservations</h2>
                <table class="table">
                    <thead><tr><th>Month</th><th>Total</th></tr></thead>
                    <tbody>@foreach($monthlyReservations as $row)<tr><td>{{ $row->month }}</td><td>{{ $row->total }}</td></tr>@endforeach</tbody>
                </table>
            </div></div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card"><div class="card-body">
                <h2 class="h5">Peak Reservation Dates</h2>
                <ul class="list-group list-group-flush">@foreach($peakDates as $row)<li class="list-group-item d-flex justify-content-between px-0"><span>{{ $row->reservation_date }}</span><strong>{{ $row->total }}</strong></li>@endforeach</ul>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card"><div class="card-body">
                <h2 class="h5">Users With Pending Requests</h2>
                <ul class="list-group list-group-flush">@forelse($usersWithPending as $row)<li class="list-group-item d-flex justify-content-between px-0"><span>{{ $row->name }}</span><strong>{{ $row->total }}</strong></li>@empty<li class="list-group-item px-0">No pending requests.</li>@endforelse</ul>
            </div></div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h2 class="h5">Reservation Count per Facility / Type</h2>
            <table class="table">
                <thead><tr><th>Facility</th><th>Category</th><th>Total</th></tr></thead>
                <tbody>@foreach($perFacility as $row)<tr><td>{{ $row->name }}</td><td>{{ $row->category }}</td><td>{{ $row->total }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h2 class="h5">Facility Usage by Month</h2>
            <table class="table">
                <thead><tr><th>Facility</th><th>Month</th><th>Total</th></tr></thead>
                <tbody>@foreach($facilityUsageByMonth as $row)<tr><td>{{ $row->facility }}</td><td>{{ $row->month }}</td><td>{{ $row->total }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h2 class="h5">User Reservation History</h2>
            <table class="table">
                <thead><tr><th>Reservation #</th><th>User</th><th>Facility</th><th>Status</th></tr></thead>
                <tbody>@foreach($userHistory as $item)<tr><td>{{ $item->reservation_number }}</td><td>{{ $item->user->name }}</td><td>{{ $item->facility->name }}</td><td>@include('partials.status-badge', ['status' => $item->status])</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>
@endsection
