@extends('layouts.app')

@section('content')
<h2>Stocks</h2>
@foreach ($stocks as $stock)
<p>
    <strong>ID:</strong> {{ $stock->id }} <br>
    <strong>Item Name:</strong> {{ $stock->item_name }} <br>
    <strong>Quantity:</strong> {{ $stock->quantity }} <br>
    <strong>Unit:</strong> {{ $stock->unit }} <br>
    <strong>Delivery ID:</strong> {{ $stock->delivery->id }}
</p>
<hr>
@endforeach
@endsection
