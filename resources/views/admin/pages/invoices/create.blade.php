@extends('dashboard')

@section('title', 'Create Invoice')

@section('content')
<div class="container mt-5">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-primary text-white">
            <h4>Create New Invoice</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('invoices.store') }}" method="POST">
                @csrf

                <div class="col-md-4 mb-3">
                    <label>Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control" required>
                </div>

                <hr>

                <h5>Purchase Items</h5>

                <table class="table table-bordered" id="productTable">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                            <th><button type="button" id="addRow" class="btn btn-sm btn-success">+</button></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <select name="product_id[]" class="form-control" required>
                                    <option value="">-- Select Product --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <td><input type="number" name="qty[]" class="form-control qty" min="1" required></td>

                            <td><input type="number" name="unit_price[]" class="form-control price" required></td>

                            <td><input type="number" name="subtotal[]" class="form-control subtotal" readonly></td>

                            <td><button type="button" class="btn btn-sm btn-danger removeRow">X</button></td>
                        </tr>
                    </tbody>
                </table>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <label>Total Amount</label>
                        <input type="number" name="total_amount" id="total_amount" class="form-control" readonly>
                    </div>

                    <div class="col-md-4">
                        <label>Paid Amount</label>
                        <input type="number" name="paid_amount" id="paid_amount" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Due Amount</label>
                        <input type="number" name="due_amount" id="due_amount" class="form-control" readonly>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary">Save Invoice</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </div>

                <div class="mt-2">
                    <a href="{{ route('invoices.report') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-text"></i> Back Report
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>

document.getElementById('addRow').addEventListener('click', function () {
    let tableBody = document.querySelector('#productTable tbody');
    let newRow = tableBody.rows[0].cloneNode(true);

    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelector('select').value = '';

    tableBody.appendChild(newRow);
});


document.addEventListener('click', function (e) {
    if (e.target.classList.contains('removeRow')) {
        if (document.querySelectorAll('#productTable tbody tr').length > 1) {
            e.target.closest('tr').remove();
            calculateTotal();
        }
    }
});


document.addEventListener('input', function () {
    let rows = document.querySelectorAll('#productTable tbody tr');

    rows.forEach(row => {
        let qty = parseFloat(row.querySelector('.qty').value) || 0;
        let price = parseFloat(row.querySelector('.price').value) || 0;

        row.querySelector('.subtotal').value = qty * price;
    });

    calculateTotal();
});


function calculateTotal() {
    let subtotals = document.querySelectorAll('.subtotal');
    let total = 0;

    subtotals.forEach(s => total += parseFloat(s.value || 0));

    document.getElementById('total_amount').value = total;

    let paid = parseFloat(document.getElementById('paid_amount').value || 0);

    document.getElementById('due_amount').value = total - paid;
}

document.getElementById('paid_amount').addEventListener('input', calculateTotal);

</script>
@endsection
