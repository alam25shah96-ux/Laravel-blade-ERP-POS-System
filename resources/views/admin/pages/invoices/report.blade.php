@extends('dashboard')

@section('title', 'Invoice Report')

@section('content')
    <div class="container mt-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-info text-dark">
                <h4>Invoice Summary Report</h4>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="card border-0 shadow-sm p-3">
                            <h6>Total Invoices</h6>
                            <h4 class="text-primary">{{ $totalRows }}</h4>
                            <div>
                                <a class="nav-link bg-warning rounded" href="{{ route('invoices.list') }}">
                                    <i class="bi bi-receipt-cutoff"></i> <span>Invoice List</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-0 shadow-sm p-3">
                            <h6>Total Amount</h6>
                            <h4 class="text-success">৳{{ number_format($totals->total_purchase_amount, 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-0 shadow-sm p-3">
                            <h6>Total Paid</h6>
                            <h4 class="text-info">৳{{ number_format($totals->total_paid_amount, 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-0 shadow-sm p-3">
                            <h6>Total Due</h6>
                            <h4 class="text-danger">৳{{ number_format($totals->total_due_amount, 2) }}</h4>
                        </div>
                    </div>
                </div>

                <hr>

                <h5 class="mt-4">Recent Invoices</h5>
                <table class="table table-bordered mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>Id</th>
                            <th>Supplier</th>
                            <th>Invoice No</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Due</th>
                        </tr>
                    </thead>
                    <tbody>
                          @foreach ($no as $item)                       
                            <tr>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['supplier_id'] }}</td>
                                <td>{{ $item['invoice_no'] }}</td>
                                <td>{{ $item['purchase_date'] }}</td>
                                <td>{{ $item['total_amount'] }}</td>
                                <td>{{ $item['paid_amount'] }}</td>
                                <td>{{ $item['due_amount'] }}</td>
                            </tr>
                         @endforeach
                    </tbody>

                </table>
                <div>
                    <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-text"></i> Add Invoice
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
