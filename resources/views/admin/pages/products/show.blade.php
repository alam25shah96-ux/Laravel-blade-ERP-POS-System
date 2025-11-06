@extends('dashboard')

@section('title', 'Product Details')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                        <h4 class="mb-0">
                            <i class="bi bi-box-seam me-2"></i> Product Details
                        </h4>
                    </div>
                    <div class="card-body text-center">

                        
                            @if (!empty($p['image']))
                                <img src="{{ asset('storage/' . $p['image']) }}" alt="Product Image" width="120"
                                    class="rounded-3 shadow-sm">
                            @else
                                <img src="https://placehold.co/120x120" alt="No Image" class="rounded-3 shadow-sm">
                            @endif
                        </div>

                     
                        <ul class="list-group text-start">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>ID:</strong> <span>{{ $p['id'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Category:</strong> <span>{{ $p['category_name'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Unit:</strong> <span>{{ $p['unit_name'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Name:</strong> <span>{{ $p['name'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Code:</strong> <span>{{ $p['code'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Cost Price:</strong> <span>{{ $p['cost_price'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Sale Price:</strong> <span>{{ $p['sale_price'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Stock Qty:</strong> <span>{{ $p['stock_qty'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Alert Qty:</strong> <span>{{ $p['alert_qty'] }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>Status:</strong>
                                <span>
                                    @if ($p['status'])
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </span>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
