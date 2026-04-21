@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="h3 mb-1">{{ $reservation->reservation_number }}</h1>
                            <p class="text-muted mb-0">{{ $reservation->user->name }} requested {{ $reservation->facility->name }}</p>
                        </div>
                        @include('partials.status-badge', ['status' => $reservation->status])
                    </div>

                    <div class="row gy-3 mb-3">
                        <div class="col-md-6"><strong>Date:</strong><div>{{ $reservation->reservation_date->format('F d, Y') }}</div></div>
                        <div class="col-md-6"><strong>Time:</strong><div>{{ $reservation->start_time }} - {{ $reservation->end_time }}</div></div>
                        <div class="col-md-6"><strong>Purpose:</strong><div>{{ $reservation->purpose }}</div></div>
                        <div class="col-md-6"><strong>Requester Email:</strong><div>{{ $reservation->user->email }}</div></div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('staff.reservations.slip', $reservation) }}" class="btn btn-outline-secondary">Reservation Slip PDF</a>
                        @if($reservation->gatePass)
                            <a href="{{ route('staff.reservations.gate-pass', $reservation) }}" class="btn btn-outline-primary">Gate Pass PDF</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <h2 class="h5">Attachments</h2>
                    <ul class="list-group list-group-flush">
                        @forelse($reservation->attachments as $attachment)
                            <li class="list-group-item px-0">
                                <div class="fw-semibold">{{ $attachment->file_type }}</div>
                                <a href="{{ Storage::url($attachment->file_path) }}" target="_blank">{{ $attachment->original_name }}</a>
                            </li>
                        @empty
                            <li class="list-group-item px-0">No attachments uploaded.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Approve or Reject</h2>
                    <form method="POST" action="{{ route('staff.reservations.update', $reservation) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Decision</label>
                            <select name="status" class="form-select" required>
                                <option value="approved">Approve</option>
                                <option value="rejected">Reject</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="4">{{ old('remarks', $reservation->remarks) }}</textarea>
                        </div>
                        <button class="btn btn-primary w-100">Save Decision</button>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <h2 class="h5">Activity Log</h2>
                    <ul class="list-group list-group-flush">
                        @foreach($reservation->activityLogs as $log)
                            <li class="list-group-item px-0">
                                <div class="fw-semibold text-capitalize">{{ $log->action }}</div>
                                <small class="text-muted">{{ $log->created_at->format('M d, Y h:i A') }}</small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
