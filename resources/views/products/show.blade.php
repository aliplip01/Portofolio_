@extends('layouts.app')

@section('content')

<div class="row">

<div class="col-md-5">
    <img src="{{ $product->image }}" class="img-fluid">
</div>

<div class="col-md-7">

    <h2>{{ $product->name }}</h2>

    <h4 class="text-danger">
        Rp {{ number_format($product->price) }}
    </h4>

    <p>{{ $product->description }}</p>

    <form action="/cart/add/{{ $product->id }}" method="POST">
        @csrf

        <button class="btn btn-danger">
            Add to Cart
        </button>
    </form>

</div>

</div>

@endsection