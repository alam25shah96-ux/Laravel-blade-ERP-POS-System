@extends('dashboard')

@section('title', 'Purchase Items')

@section('content')
    <div class="container mt-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Purchase Items List</h4>
                <a href="#" class="btn btn-light btn-sm">
                    <i class="bi bi-plus-circle"></i> Add New Item
                </a>
            </div>

            <div class="card-body">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>ID</th>
                            <th>Invoice No</th>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @foreach ($purchase_item as $item)
                            <tr>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['purchase_id'] }}</td>
                                <td>{{ $item['product_id'] }}</td>
                                <td>{{ $item['qty'] }}</td>
                                <td>{{ $item['unit_price'] }}</td>
                                <td>{{ $item['subtotal'] }}</td>
                                <td>
                                    <x-button bg="success" href="#">View</x-button>
                                    <x-button href="#">Edit</x-button>

                                    <form action="#" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-center">
                    {{ $purchase_item->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
