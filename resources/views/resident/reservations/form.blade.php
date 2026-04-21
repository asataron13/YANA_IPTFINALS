@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <h1 class="h3 mb-4">Create Reservation Request</h1>

            <form method="POST" enctype="multipart/form-data" action="{{ route('resident.reservations.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Facility / Equipment</label>
                        <select name="facility_id" class="form-select" required>
                            <option value="">Select facility</option>
                            @foreach($facilities as $facility)
                                <option value="{{ $facility->id }}" @selected(old('facility_id') == $facility->id)>{{ $facility->name }} ({{ $facility->category }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Reservation Date</label>
                        <input type="date" name="reservation_date" value="{{ old('reservation_date') }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Purpose</label>
                        <input type="text" name="purpose" value="{{ old('purpose') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Attachment 1</label>
                        <input type="file" name="attachments[]" class="form-control">
                        <input type="hidden" name="attachment_labels[]" value="valid ID">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Attachment 2</label>
                        <input type="file" name="attachments[]" class="form-control">
                        <input type="hidden" name="attachment_labels[]" value="request letter">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Attachment 3</label>
                        <input type="file" name="attachments[]" class="form-control">
                        <input type="hidden" name="attachment_labels[]" value="proof of payment">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Attachment 4</label>
                        <input type="file" name="attachments[]" class="form-control">
                        <input type="hidden" name="attachment_labels[]" value="supporting document">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Submit Request</button>
                    <a href="{{ route('resident.reservations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
