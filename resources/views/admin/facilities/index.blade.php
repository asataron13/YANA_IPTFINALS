@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Manage Facilities</h1>
            <p class="text-muted mb-0">Create and maintain bookable facilities and equipment.</p>
        </div>
        <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary">Add Facility</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($facilities as $facility)
                        <tr>
                            <td>{{ $facility->name }}</td>
                            <td>{{ $facility->category }}</td>
                            <td>{{ $facility->capacity }}</td>
                            <td class="text-capitalize">{{ $facility->availability_status }}</td>
                            <td class="text-end"><a href="{{ route('admin.facilities.edit', $facility) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $facilities->links() }}
        </div>
    </div>
@endsection
