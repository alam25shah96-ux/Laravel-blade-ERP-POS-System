@extends('dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- ==== SUMMARY CARDS ==== -->
    <div class="row g-3 mt-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Products</h6>
                    <h3 class="fw-bold">{{ $totalProducts ?? 0 }}</h3>
                    <p class="text-success small mb-0"><i class="bi bi-box"></i> Active in stock</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Customers</h6>
                    <h3 class="fw-bold">{{ $totalCustomers ?? 0 }}</h3>
                    <p class="text-primary small mb-0"><i class="bi bi-people"></i> Registered users</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Sales Today</h6>
                    <h3 class="fw-bold">{{ number_format($todaySales ?? 0, 2) }}৳</h3>
                    <p class="text-warning small mb-0"><i class="bi bi-cash-stack"></i> Daily revenue</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Invoices</h6>
                    <h3 class="fw-bold">{{ $totalInvoices ?? 0 }}</h3>
                    <p class="text-danger small mb-0"><i class="bi bi-receipt"></i> Processed this month</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ==== RECENT SALES ==== -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light fw-bold">Recent Sales</div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Invoice No</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales ?? [] as $sale)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><a href="{{ route('invoices.show', $sale->id) }}">{{ $sale->invoice_no }}</a></td>
                            <td>{{ $sale->customer->name ?? 'N/A' }}</td>
                            <td>{{ $sale->sale_date }}</td>
                            <td class="text-end">{{ number_format($sale->total_amount, 2) }}৳</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No recent sales found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==== LOW STOCK ==== -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light fw-bold">Low Stock Alerts</div>
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowStockProducts ?? [] as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->category->name ?? 'N/A' }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <span class="badge bg-danger">Low</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">All stocks are healthy.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
