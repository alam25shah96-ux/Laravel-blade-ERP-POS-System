@extends('dashboard')

@section('title', 'Products')

@section('content')
    <div class="container mt-5">
        <h3>Products List</h3>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="my-3 text-end">
            <a href="{{ route('products.create') }}" class="btn btn-info">Add NEW</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Photo</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $item)
                    <tr>
                        <td>{{ $item['id'] }}</td>

                        <td>
                            @if (!empty($item['image']))
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="product-photo" width="80">
                            @else
                                <img src="https://placehold.co/80x80" alt="no image">
                            @endif
                        </td>

                        <td>{{ $item['category_id'] }}</td>
                        <td>{{ $item['unit_id'] }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['status'] }}</td>

                        <td>
                            <x-button bg="dark" href="{{ route('products.show', $item['id']) }}">View</x-button>

                        
                            <x-button href="{{ route('products.edit', $item['id']) }}">Edit</x-button>
                            
                            <form action="{{ route('products.destroy', $item['id']) }}" method="POST" class="d-inline">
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
            {{ $products->links() }}
        </div>
    </div>
@endsection
