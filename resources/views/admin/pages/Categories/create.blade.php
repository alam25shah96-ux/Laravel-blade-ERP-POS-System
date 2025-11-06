@extends('dashboard')

@section('title', 'Create Category')

@section('content')
    <div class="container-xxl flex-grow-1 mt-5 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <a href="{{ url('/categories') }}" class="text-muted fw-light text-decoration-none">Category /</a>
            Create
        </h4>

        <div class="card mt-3 shadow-sm">
            <h5 class="card-header bg-primary text-white">Create Category</h5>

            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf


                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Enter category name">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
