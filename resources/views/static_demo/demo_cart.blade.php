@extends('layouts.demo_app')

@section('content')
    <div class="container my-5">
        <h2 class="text-center mb-4">🛒 My Cart</h2>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (!empty($cart))
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr class="text-center">
                        <th>Id</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $item)
                        <tr>
                            <td>{{ $item['product_id'] }}</td>
                            <td>{{ $item['name'] }}</td>                           
                            <td>৳ {{ $item['price'] }}</td>
                            <td>{{ $item['qty'] }}</td>
                            <td>৳ {{ $item['qty'] * $item['price'] }}</td>
                            <td><a href="{{ route('remove.cart', $item['product_id']) }}"
                            {{-- <td><a href="{{ route('remove.cart', $item['product_id']) }}" --}}
                                    class="btn btn-danger btn-sm">Remove</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end">
                <a href="{{ route('clear.cart') }}" class="btn btn-outline-danger btn-sm ">Clear Cart</a>
                {{-- <a href="{{ route('clear.cart') }}" class="btn btn-outline-danger btn-sm">Clear Cart</a> --}}
                <a href="{{ route('invoice.cart') }}" class="btn btn-success btn-sm">process for invoice</a>
            </div>
        @else
            <div class="alert alert-info text-center">Your cart is empty!</div>
        @endif
    </div>
    </div>
@endsection
