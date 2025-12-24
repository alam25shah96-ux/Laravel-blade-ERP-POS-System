@extends('dashboard')

@section('title', 'Create Product')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <a href="{{ route('products.index') }}" class="text-muted fw-light text-decoration-none">Products /</a> Create
        </h4>

        <div class="card shadow-sm">
            <h5 class="card-header bg-primary text-white">Create Product</h5>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-flex align-items-center gap-2">
                            PHOTO
                            <span class="text-primary" data-bs-toggle="tooltip" data-bs-html="true"
                                data-bs-placement="right"
                                title="📷 <b>Upload your profile photo</b><br>
                                <small>Allowed formats: JPG, PNG, JPEG<br>Max size: 2 MB<br>Image
                                dimension<br> must be 200 x 200</small>">
                                <i class="bx bx-info-circle fs-5"></i>
                            </span>

                        </label>

                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach ($category as $item)
                                <option value="{{ $item->id }}" {{ old('category_id') == $item->id ? 'selected' : '' }}>
                                    {{ ucfirst($item->name) }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Units</label>
                        <select name="unit_id" class="form-select @error('unit_id') is-invalid @enderror">
                            <option value="">-- Select units --</option>
                            @foreach ($units as $item)
                                <option value="{{ $item->id }}" {{ old('unit_id') == $item->id ? 'selected' : '' }}>
                                    {{ ucfirst($item->name) }}
                                </option>
                            @endforeach
                        </select>

                        @error('unit_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $product->name ?? '') }}" step="0.01" placeholder="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Code No</label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                value="{{ old('stock', $product->code ?? '') }}" placeholder="code">
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Cost Price</label>
                            <input type="number" name="cost_price"
                                class="form-control @error('cost_price') is-invalid @enderror"
                                value="{{ old('cost_price', $product->cost_price ?? '') }}" placeholder="unit price">
                            @error('cost_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Sale Price</label>
                            <input type="number" name="sale_price"
                                class="form-control @error('sale_price') is-invalid @enderror"
                                value="{{ old('sale_price', $product->sale_price ?? '') }}" placeholder="sale price">
                            @error('sale_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Stock QTY</label>
                            <input type="number" name="stock_qty"
                                class="form-control @error('stock_qty') is-invalid @enderror"
                                value="{{ old('stock_qty', $product->stock_qty ?? '') }}"
                                placeholder="Enter stock quantity">
                            @error('stock_qty')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Alert QTY</label>
                            <input type="number" name="alert_qty"
                                class="form-control @error('alert_qty') is-invalid @enderror"
                                value="{{ old('alert_qty', $product->alert_qty ?? '') }}" placeholder="end total">
                            @error('alert_qty')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', 1) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">
                            {{ isset($product) ? 'Update Product' : 'Create Product' }}
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary px-4">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
