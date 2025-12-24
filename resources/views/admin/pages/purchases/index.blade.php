@extends('dashboard')

@section('title', 'purchases')

@section('content')
    <div class="container mt-5">
        <h3>Purchases List</h3>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="my-3 text-end">
            <a href="{{ route('purchases.create') }}" class="btn btn-info">Add NEW</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Supplier</th>
                    <th>Invoice</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Due</th>
                    <th>Created-By</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($purchases as $item)
                    <tr>
                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['supplier_id'] }}</td>
                        <td>{{ $item['invoice_no'] }}</td>
                        <td>{{ $item['purchase_date'] }}</td>
                        <td>{{ $item['total_amount'] }}</td>
                        <td>{{ $item['paid_amount'] }}</td>
                        <td>{{ $item['due_amount'] }}</td>
                        <td>{{ $item['created_by'] }}</td>
                        <td>
                            <x-button bg="dark" href="">View</x-button>


                            <x-button href="">Edit</x-button>

                            <form action="" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        <div class="d-flex justify-content-center">
            {{ $purchases->links() }}
        </div>
    </div>
@endsection
