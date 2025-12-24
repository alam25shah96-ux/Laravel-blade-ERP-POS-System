@extends('dashboard')

@section('title', 'Invoice List')

@section('content')
    <div class="container mt-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-primary text-white">
                <h4>Invoice List</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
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
                        @foreach ($list as $item)
                            <tr>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['supplier_id'] }}</td>
                                <td>{{ $item['invoice_no'] }}</td>
                                <td>{{ $item['purchase_date'] }}</td>
                                <td>{{ $item['total_amount'] }}</td>
                                <td>{{ $item['paid_amount'] }}</td>
                                <td>{{ $item['due_amount'] }}</td>
                                <td>
                                    <a href="{{ route('invoices.show', $item['id']) }}" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-file-earmark-text"></i> View Invoice
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $list->links() }}
                </div>
                <div>
                    <a href="{{ route('invoices.report') }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-file-earmark-text"></i> Back report
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
