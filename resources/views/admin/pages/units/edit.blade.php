@extends('dashboard')

@section('title', 'Edit units')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">
        <a href="{{ url('/units') }}" class="text-muted fw-light text-decoration-none">units /</a> 
        Edit
    </h4>

    <div class="card mt-3 shadow-sm">
        <h5 class="card-header bg-primary text-white">Edit units</h5>

        <div class="card-body">
            <form action="{{ route('units.update', $units->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class=" card-body">
                    <label class="form-label fw-semibold">Units Name</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $units->name) }}" 
                        placeholder="Enter user name">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

               
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">Update Units</button>
                    <a href="{{ url('/units') }}" class="btn btn-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
