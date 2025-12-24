@extends('dashboard')

@section('title', 'Invoice')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white">
                <h4>Invoice Preview</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5><strong>Supplier:</strong> ABC Traders</h5>
                        <p>Address: Dhaka, Bangladesh<br>
                            Phone: +880123456789
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h5><strong>Invoice No:</strong> INV-1001</h5>
                        <p>Date: 2025-10-26</p>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Laptop</td>
                            <td>2</td>
                            <td>55000</td>
                            <td>110000</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Mouse</td>
                            <td>5</td>
                            <td>500</td>
                            <td>2500</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Sub Total</th>
                            <th>112500</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Paid</th>
                            <th>100000</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Due</th>
                            <th>12500</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="text-center mt-4">
                    <button class="btn btn-success"><i class="bi bi-printer"></i> Print Invoice</button>
                </div>
                <div>
                    <a href="{{ route('invoices.list') }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-file-earmark-text"></i> Back List
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
