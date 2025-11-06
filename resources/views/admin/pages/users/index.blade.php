@extends('dashboard')
@section('title', 'users')
@section('content')
    <div class="container">
        <h3 class="mt-5">users List</h3>
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="my-3 text-end">
            <a href="{{ route('users.create') }}" class="btn btn-info">Add NEW</a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>name</th>
                    <th>Role</th>
                    <th>Photo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($user as $i => $item)
                    <tr>
                        <td>{{ $user->firstItem() + $i }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['role_id'] }}</td>
                        <td>
                            @if ($item['photo'] !== null)
                                <img src="{{ asset('storage/' . $item['photo']) }}" class="square me-2"
                                    alt="profile photo" width="100">
                            @else
                                <img src="https://placehold.co/50" class="square me-2" alt="profile photo">
                            @endif
                        </td>
                        <td><span
                                class="badge bg-{{ $item['is_active'] ? 'success' : 'danger' }}">{{ $item['is_active'] ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td>
                            {{-- <a href="/trainees/{{ $item['id'] }}" class="btn btn-primary">View</a> --}}
                            <x-button bg="dark"
                                href="{{ route('users.show', $item['id']) }}">View</x-button>

                            <x-button
                                href="{{ route('users.edit', ['id' => $item['id'], 'page' => request('page', 1)]) }}">Edit</x-button>

                            <form action="{{ route('users.destroy', $item['id']) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5">
                        {{ $user->links('vendor.pagination.bootstrap-5') }}
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
