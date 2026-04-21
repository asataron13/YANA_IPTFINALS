@extends('layouts.guest')

@section('content')
    <div class="text-center">
        <h3 class="fw-bold">Welcome</h3>
        <p class="text-muted">Use the login page to access the Facility Reservation & Gate Pass System.</p>
        <a href="{{ route('login') }}" class="btn btn-primary">Go to Login</a>
    </div>
@endsection
