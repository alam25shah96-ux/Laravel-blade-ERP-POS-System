@extends('dashboard')

@section('title', 'Edit categories')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">
        <a href="{{ url('/categories') }}" class="text-muted fw-light text-decoration-none">Category /</a> 
        Edit
    </h4>

    <div class="card mt-3 shadow-sm">
        <h5 class="card-header bg-primary text-white">Edit Category</h5>

        <div class="card-body">
            <form action="{{ route('categories.update', $cate->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class=" card-body">
                    <label class="form-label fw-semibold">Category Name</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $cate->name) }}" 
                        placeholder="Enter category name">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

               
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">Update </button>
                    <a href="{{ url('/categories') }}" class="btn btn-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
