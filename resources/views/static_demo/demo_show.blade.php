@extends('layouts.demo_app')

@section('content')
    <div class="container mt-5">


        <div class="invoice-box p-4 shadow-lg bg-white rounded-4">


            <div class="invoice-header d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div class="div1">
                    <h4 class="fw-bold text-primary">🧾 ERP POS Invoice</h4>
                    <p class="text-muted mb-0">Invoice No: <strong>{{ 'INV-00' . $sale->invoice_no }}</strong></p>

                    <p class="text-muted fw-bold mb-0"><strong>Paid:</strong> ৳{{ number_format($sale->paid_amount, 2) }}</p>
                    <p class="text-muted fw-bold mb-0"><strong>Due:</strong> ৳{{ number_format($sale->due_amount, 2) }}</p>

                </div>
                <div class="div2">
                    <p class="text-muted fw-bold mb-0"><strong>Date:</strong> {{ $sale->date }}</p>
                </div>
 

            </div>


            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->product->name ?? 'N/A' }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>৳{{ number_format($item->unit_price, 2) }}</td>
                            <td>৳{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
            <div class="text-end">
                <h3 class="text-muted fw-bold mb-0"><strong>Total:</strong> ৳{{ number_format($sale->total_amount, 2) }}
                </h3>
            </div>

            <div class="text-center mt-4 mx-3">
                <p class="text-muted mb-2">Thank you for your purchase! 💙</p>
                <button onclick="window.print()" class="btn btn-success px-4 py-2 rounded-pill">
                    🖨️ Print Invoice
                </button>
            </div>

        </div>
    </div>


    <style>
        @media print {

            .btn,
            nav,
            footer {
                display: none !important;
            }

            body {
                background: #fff !important;
            }
        }
    </style>
@endsection
