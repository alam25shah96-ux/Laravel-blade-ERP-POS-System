@extends('dashboard')

@section('title', 'Images')

@section('content')
    <div class="container mt-5">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="mb-4 text-center">
            <i class="bi bi-image me-2"></i> All Images
        </h1>


        <div class="row">
            @foreach ($image as $item)
                <div class="col-md-6 mb-4 d-flex justify-content-center">
                    <div class="card shadow-sm" style="width: 90%;">
                        @if (!empty($item['image']))
                            <img src="{{ asset('storage/' . $item['image']) }}" alt="User-photo"
                                class="card-img-top img-fluid rounded" style="height: 500px; object-fit: cover;">
                        @else
                            <img src="https://placehold.co/500x300?text=No+Image" alt="no image"
                                class="card-img-top img-fluid rounded">
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
