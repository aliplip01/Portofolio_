@extends('layouts.app')

@section('content')

<div class="row">

@foreach($products as $product)

<div class="col-md-3 mb-4">
    <div class="card h-100">

        <img src="{{ $product->image }}" class="card-img-top">

        <div class="card-body">
            <h5>{{ $product->name }}</h5>

            <p>Rp {{ number_format($product->price) }}</p>

            <a href="/products/{{ $product->id }}" class="btn btn-danger w-100">
                Detail
            </a>
        </div>
    </div>
</div>

@endforeach

</div>

@endsection