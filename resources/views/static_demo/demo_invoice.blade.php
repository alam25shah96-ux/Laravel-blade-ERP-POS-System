@extends('layouts.demo_app')

@section('content')
    <div class="container mt-5">
        <div class="invoice-box p-4 shadow-lg bg-white rounded-4">

            {{-- 🔹 Header --}}
            <div class="invoice-header d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h4 class="fw-bold text-primary">🧾 Processing </h4>
                    <p class="text-muted">Date: {{ date('Y-m-d') }}</p>
                </div>
            </div>

            {{-- 🔹 Table --}}
            <table class="table table-bordered text-center align-middle mb-4">
                <thead class="table-light">
                    <tr>
                        <th>#Id</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price (৳)</th>
                        <th>Subtotal (৳)</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @foreach ($cart as $item)
                        @php
                            $subtotal = $item['price'] * $item['qty'];
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['qty'] }}</td>
                            <td>৳ {{ number_format($item['price'], 2) }}</td>
                            <td>৳ {{ number_format($subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- 🔹 Totals + Paid Input --}}
            <div class="row mt-4">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <table class="table table-borderless text-end fw-semibold">
                        <tr>
                            <td>Total:</td>
                            <td><input type="number" id="total_amount" class="form-control text-end fw-bold border-0 bg-light" value="{{ number_format($total, 2, '.', '') }}" readonly></td>
                        </tr>
                        <tr>
                            <td>Paid:</td>
                            <td><input type="number" id="paid_amount" class="form-control text-end fw-bold" placeholder="Enter paid amount"></td>
                        </tr>
                        <tr>
                            <td>Due:</td>
                            <td><input type="number" id="due_amount" class="form-control text-end fw-bold border-0 bg-light" readonly></td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- 🔹 Submit Button --}}
            <div class="text-end mt-4">
                <form action="{{ route('invoice.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="total" id="total_input">
                    <input type="hidden" name="paid" id="paid_input">
                    <input type="hidden" name="due" id="due_input">
                    <button type="submit" class="btn btn-success px-4">
                        💾 Save & View Invoice
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- 🔹 Auto Calculation Script --}}
    <script>
        const totalInput = document.getElementById('total_amount');
        const paidInput = document.getElementById('paid_amount');
        const dueInput = document.getElementById('due_amount');

        const totalHidden = document.getElementById('total_input');
        const paidHidden = document.getElementById('paid_input');
        const dueHidden = document.getElementById('due_input');

        paidInput.addEventListener('input', function() {
            const total = parseFloat(totalInput.value) || 0;
            const paid = parseFloat(this.value) || 0;
            let due = total - paid;
            if (due < 0) due = 0;

            dueInput.value = due.toFixed(2);

            totalHidden.value = total.toFixed(2);
            paidHidden.value = paid.toFixed(2);
            dueHidden.value = due.toFixed(2);
        });
    </script>
@endsection
