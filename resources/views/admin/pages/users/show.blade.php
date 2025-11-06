@extends('dashboard')
@section('title', 'User Profile')
@section('content')
    <div class="container">
        <h3 class="mt-5">user Profile</h3>
        <ul>
            <li><b>User ID:</b> {{ $user['id'] }}</li>
            <li><b>User Name:</b> {{ $user['name'] }}</li>
            <li><b>User Role:</b> {{ $user['role_name'] }}</li>
            <li><b>User Photo:</b> {{ $user['photo'] }}</li>
        </ul>
    </div>
@endsection
