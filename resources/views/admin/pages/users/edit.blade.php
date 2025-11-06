@extends('dashboard')

@section('title', 'Edit User')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">
        <a href="{{ url('/users') }}" class="text-muted fw-light text-decoration-none">Users /</a> 
        Edit
    </h4>

    <div class="card mt-3 shadow-sm">
        <h5 class="card-header bg-primary text-white">Edit User</h5>

        <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <input type="hidden" name="page" value="{{ $page }}">
                <div class=" card-body">
                    <label class="form-label fw-semibold">User Name</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $user->name) }}" 
                        placeholder="Enter user name">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

               
                <div class=" card-body">
                    <label class="form-label fw-semibold">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        value="{{ old('email', $user->email) }}" 
                        placeholder="Enter email address">

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

              
                <div class="card-body">
                    <label class="form-label fw-semibold">Role</label>
                    <select 
                        name="role_id" 
                        class="form-select @error('role_id') is-invalid @enderror">

                        @foreach ($roles as $item)
                            <option value="{{ $item->id }}" {{ old('role_id', $user->role_id) == $item->id ? 'selected' : '' }}>
                                {{ ucfirst($item->name) }}
                            </option>
                        @endforeach
                    </select>

                    @error('role_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                 <div class="mb-3">
                        <label class="form-label fw-semibold d-flex align-items-center gap-2">
                            Photo
                            <span class="text-primary" data-bs-toggle="tooltip" data-bs-html="true"
                                data-bs-placement="right"
                                title="📷 <b>Upload your profile photo</b><br>
                                <small>Allowed formats: JPG, PNG, JPEG<br>Max size: 2 MB<br>Image
                                dimension<br> must be 200 x 200</small>">
                                <i class="bx bx-info-circle fs-5"></i>
                            </span>

                        </label>

                        <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">

                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
               
                <div class=" card-body">
                    <label class="form-label fw-semibold">Password </label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        placeholder="Enter new password">

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

             
                <div class=" card-body">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        class="form-control" 
                        placeholder="Re-enter password">
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">Update User</button>
                    <a href="{{ url('/userss') }}" class="btn btn-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
