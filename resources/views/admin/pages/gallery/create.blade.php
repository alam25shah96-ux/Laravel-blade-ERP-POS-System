<div>
    <!-- Be present above all else. - Naval Ravikant -->
</div>
@extends('dashboard')

@section('title', 'Create gallery')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <a href="" class="text-muted fw-light text-decoration-none">Gallery /</a> Create
        </h4>
        <div class="card shadow-sm">
            <h5 class="card-header bg-primary text-white">Create Gallery</h5>
            <div class="card-body">
                <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-flex align-items-center gap-2">
                            IMAGE
                            <span class="text-primary" data-bs-toggle="tooltip" data-bs-html="true"
                                data-bs-placement="right"
                                title="📷 <b>Upload your profile photo</b><br>
                                <small>Allowed formats: JPG, PNG, JPEG<br>Max size: 2 MB<br>Image
                                dimension<br> must be 200 x 200</small>">
                                <i class="bx bx-info-circle fs-5"></i>
                            </span>

                        </label>

                        <input type="file" name='image[]' multiple
                            class="form-control @error('image') is-invalid @enderror">

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">Create Image</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
