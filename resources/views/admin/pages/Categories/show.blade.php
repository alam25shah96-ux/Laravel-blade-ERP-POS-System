@extends('dashboard')
@section('title', 'Category detail')
@section('content')
    <div class="container mt-5">
        <h3>Category Details</h3>
        <ul>
            <li><b> ID:</b> {{ $cate['id'] }}</li>
            <li><b> Name:</b> {{ $cate['name'] }}</li>
           
        </ul>
    </div>
@endsection
