@extends('layouts.app')

@section('content')
<h2>Customers</h2>
@foreach ($customers as $customer)
<p>
    <strong>ID:</strong> {{ $customer->id }} <br>
    <strong>Name:</strong> {{ $customer->name }} <br>
    <strong>Email:</strong> {{ $customer->email }} <br>
    <strong>Phone:</strong> {{ $customer->phone }}
</p>
<hr>
@endforeach
@endsection
