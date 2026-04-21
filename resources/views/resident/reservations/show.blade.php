@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="h3 mb-1">{{ $reservation->reservation_number }}</h1>
                            <p class="text-muted mb-0">{{ $reservation->facility->name }} • {{ $reservation->reservation_date->format('F d, Y') }}</p>
                        </div>
                        @include('partials.status-badge', ['status' => $reservation->status])
                    </div>

                    <div class="row gy-3">
                        <div class="col-md-6"><strong>Purpose:</strong><div>{{ $reservation->purpose }}</div></div>
                        <div class="col-md-6"><strong>Schedule:</strong><div>{{ $reservation->start_time }} - {{ $reservation->end_time }}</div></div>
                        <div class="col-md-6"><strong>Remarks:</strong><div>{{ $reservation->remarks ?? 'No remarks yet.' }}</div></div>
                        <div class="col-md-6"><strong>Processed By:</strong><div>{{ $reservation->processor?->name ?? 'Not yet processed' }}</div></div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <h2 class="h5">Activity Log</h2>
                    <ul class="list-group list-group-flush">
                        @foreach($reservation->activityLogs as $log)
                            <li class="list-group-item px-0">
                                <div class="fw-semibold text-capitalize">{{ $log->action }}</div>
                                <div>{{ $log->description }}</div>
                                <small class="text-muted">{{ $log->created_at->format('M d, Y h:i A') }} {{ $log->creator ? 'by '.$log->creator->name : '' }}</small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Attachments</h2>
                    <ul class="list-group list-group-flush mb-3">
                        @forelse($reservation->attachments as $attachment)
                            <li class="list-group-item px-0">
                                <div class="fw-semibold">{{ $attachment->file_type }}</div>
                                <a href="{{ Storage::url($attachment->file_path) }}" target="_blank">{{ $attachment->original_name }}</a>
                            </li>
                        @empty
                            <li class="list-group-item px-0">No attachments uploaded.</li>
                        @endforelse
                    </ul>

                    @if($reservation->gatePass)
                        <a href="{{ route('resident.gate-passes.show', $reservation->gatePass) }}" class="btn btn-outline-primary w-100 mb-2">Preview Gate Pass</a>
                        <a href="{{ route('resident.gate-passes.download', $reservation->gatePass) }}" class="btn btn-primary w-100">Download Gate Pass</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
