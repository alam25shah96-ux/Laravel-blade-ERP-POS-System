@extends('dashboard')
@section('title', 'units')
@section('content')
    <div class="container">

        <div class="my-3 text-end mt-5">

            <a href="{{ route('units.create') }}" class="btn btn-info">Add NEW</a>
        </div>
        <table class="table table-striped">
            <h3>Units List</h3>
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <thead>
                <tr>
                    <th>Id</th>
                    <th>name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($unit as $item)
                    <tr>

                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>
                            <x-button bg="dark" href="{{ route('units.show', $item['id']) }}">Details</x-button>

                            <x-button href="{{ route('units.edit', $item['id']) }}">Edit</x-button>

                            <form action="{{ route('units.destroy', $item['id']) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
