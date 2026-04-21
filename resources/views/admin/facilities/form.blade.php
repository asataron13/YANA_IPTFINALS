@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <h1 class="h3 mb-4">{{ $facility->exists ? 'Edit Facility' : 'Create Facility' }}</h1>

            <form method="POST" enctype="multipart/form-data" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}">
                @csrf
                @if($facility->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ old('name', $facility->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" value="{{ old('category', $facility->category) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" value="{{ old('capacity', $facility->capacity) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" value="{{ old('location', $facility->location) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="availability_status" class="form-select">
                            @foreach(['available', 'maintenance', 'unavailable'] as $status)
                                <option value="{{ $status }}" @selected(old('availability_status', $facility->availability_status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $facility->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">{{ $facility->exists ? 'Update Facility' : 'Save Facility' }}</button>
                    <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
