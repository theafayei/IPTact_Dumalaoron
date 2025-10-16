@extends('layouts.app')

@section('content')
<h2>Deliveries</h2>
@foreach ($deliveries as $delivery)
<p>
    <strong>ID:</strong> {{ $delivery->id }} <br>
    <strong>Customer:</strong> {{ $delivery->customer->name }} <br>
    <strong>Address:</strong> {{ $delivery->address }} <br>
    <strong>Status:</strong> {{ $delivery->status }} <br>
    <strong>Date:</strong> {{ $delivery->delivery_date }}
</p>
<hr>
@endforeach
@endsection
