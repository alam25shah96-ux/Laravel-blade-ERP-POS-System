@extends('dashboard')
@section('title', 'role detail')
@section('content')
    <div class="container mt-5">
        <h3>Role Details</h3>
        <ul>
            <li><b> ID:</b> {{ $role['id'] }}</li>
            <li><b> Name:</b> {{ $role['name'] }}</li>
           
        </ul>
    </div>
@endsection
