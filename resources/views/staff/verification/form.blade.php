@extends('layouts.app')

@section('content')
    <div class="card mx-auto" style="max-width: 520px;">
        <div class="card-body p-4">
            <h1 class="h3 mb-3">Verify Gate Pass</h1>
            <p class="text-muted">Paste the verification token from the QR code link or scan the QR to open the verification page directly.</p>
            <form method="GET" onsubmit="this.action='{{ url('/verify') }}/' + document.getElementById('token').value;">
                <div class="mb-3">
                    <label class="form-label">Verification Token</label>
                    <input type="text" id="token" class="form-control" placeholder="Enter verification token" required>
                </div>
                <button class="btn btn-primary w-100">Verify</button>
            </form>
        </div>
    </div>
@endsection
