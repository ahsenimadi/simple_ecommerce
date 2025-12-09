@extends('layouts.front')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        @foreach($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h3>{{ $product->name }}</h3>
                    <p class="text-danger">₹{{ $product->price }}</p>
                    <p class="text-muted">{{ $product->stock }} in stock</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('cart.add', $product->id) }}" class="text-decoration-none">Add to Cart</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
