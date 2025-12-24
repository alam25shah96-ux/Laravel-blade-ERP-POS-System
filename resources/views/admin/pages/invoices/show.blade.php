@extends('dashboard')

@section('title', 'Invoice')

@section('content')
    <div class="container mt-5" id="invoiceArea">

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white">
                <h4>Invoice Preview</h4>
            </div>

            <div class="card-body">

           
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5><strong>Supplier:</strong> 
                            {{ $invoice->supplier->name ?? 'No Supplier' }}
                        </h5>

                        <p>
                            Address: {{ $invoice->supplier->address ?? 'N/A' }} <br>
                            Phone: {{ $invoice->supplier->phone ?? 'N/A' }}
                        </p>
                    </div>

                    <div class="col-md-6 text-end">
                        <h5><strong>Invoice No:</strong> {{ $invoice->invoice_no }}</h5>
                        <p>Date: {{ $invoice->purchase_date }}</p>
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
                        @foreach ($invoice->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->product->name ?? 'Unknown' }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ $item->unit_price }}</td>
                                <td>{{ $item->subtotal }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Sub Total</th>
                            <th>{{ $invoice->total_amount }}</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Paid</th>
                            <th>{{ $invoice->paid_amount }}</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Due</th>
                            <th>{{ $invoice->due_amount }}</th>
                        </tr>
                    </tfoot>
                </table>

          
                <div class="text-center mt-4">
                    <button class="btn btn-success" onclick="printInvoice()">
                        <i class="bi bi-printer"></i> Print Invoice
                    </button>
                </div>

                <div class="mt-3">
                    <a href="{{ route('invoices.list') }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-arrow-left"></i> Back List
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function printInvoice() {
    var originalContent = document.body.innerHTML;
    var printArea = document.getElementById('invoiceArea').innerHTML;

    document.body.innerHTML = printArea;
    window.print();
    document.body.innerHTML = originalContent;
}
</script>
@endsection
