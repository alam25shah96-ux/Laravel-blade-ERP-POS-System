@extends('dashboard')
@section('title', 'unit detail')
@section('content')
    <div class="container mt-5">
        <h3>Unit Details</h3>
        <ul>
            <li><b> ID:</b> {{ $unit['id'] }}</li>
            <li><b> Name:</b> {{ $unit['name'] }}</li>
           
        </ul>
    </div>
@endsection
