@extends('dashboard')

@section('title', 'Edit Product')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-info text-dark text-center py-3 rounded-top-4">
                    <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Product</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        @method('PUT')

                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                       
                        <div class="mb-3">
                            <label class="form-label fw-bold">Unit</label>
                            <select name="unit_id" class="form-select" required>
                                <option value="">Select Unit</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}" {{ $unit->id == $product->unit_id ? 'selected' : '' }}>
                                        {{ $unit->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                       
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                        </div>

                       
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Code</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code', $product->code) }}" required>
                        </div>

                       
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Cost Price</label>
                                <input type="number" step="0.01" name="cost_price" class="form-control" value="{{ $product->cost_price }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Sale Price</label>
                                <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ $product->sale_price }}" required>
                            </div>
                        </div>

                       
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Stock Qty</label>
                                <input type="number" step="0.01" name="stock_qty" class="form-control" value="{{ $product->stock_qty }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Alert Qty</label>
                                <input type="number" step="0.01" name="alert_qty" class="form-control" value="{{ $product->alert_qty }}">
                            </div>
                        </div>

                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ $product->status ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ !$product->status ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                      
                        <div class="mb-3 text-center">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" width="100" class="rounded mb-2 shadow-sm">
                            @else
                                <img src="https://placehold.co/100x100" alt="No Image" class="rounded mb-2 shadow-sm">
                            @endif
                            <input type="file" name="image" class="form-control mt-2">
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary px-5">Update</button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary px-4 ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
