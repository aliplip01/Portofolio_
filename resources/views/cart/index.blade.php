@extends('layouts.app')

@section('content')

<h2>Shopping Cart</h2>

<table class="table">

<tr>
    <th>Product</th>
    <th>Price</th>
</tr>

@foreach($cart as $item)

<tr>
    <td>{{ $item['name'] }}</td>
    <td>Rp {{ number_format($item['price']) }}</td>
</tr>

@endforeach

</table>

<a href="/checkout" class="btn btn-success">
    Checkout
</a>

@endsection