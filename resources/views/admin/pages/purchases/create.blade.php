@extends('dashboard')

@section('title', 'Create Purchases')

@section('content')
    <div class="container mt-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-primary text-white">
                <h4>Create New Purchases</h4>
            </div>
            <div class="card-body">
                <form action="#" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>ID</label>
                            <input type="text" name="invoice_no" class="form-control" placeholder="INV-001">
                        </div>

                        <div class="col-md-4">
                            <label>Supplier</label>
                            <select name="supplier_id" class="form-control">
                                <option selected disabled>Select Supplier</option>
                                <option>Supplier 1</option>
                                <option>Supplier 2</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label>Invoice No</label>
                        <input type="text" name="invoice_no" class="form-control" placeholder="INV-001">
                    </div>
                    <div class="col-md-4">
                        <label>Date</label>
                        <input type="date" name="purchase_date" class="form-control">
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-4">
                            <label>Total Amount</label>
                            <input type="number" class="form-control" placeholder="Total Amount">
                        </div>
                        <div class="col-md-4">
                            <label>Paid Amount</label>
                            <input type="number" class="form-control" placeholder="Paid Amount">
                        </div>
                        <div class="col-md-4">
                            <label>Due Amount</label>
                            <input type="number" class="form-control" placeholder="Due Amount">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>Note</label>
                        <textarea class="form-control" rows="2" placeholder="Write any note..."></textarea>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
