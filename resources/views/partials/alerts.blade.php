@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4">{{ session('success') }}</div>
@endif

@if (session('status'))
    <div class="alert alert-info border-0 shadow-sm rounded-4">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-4">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
