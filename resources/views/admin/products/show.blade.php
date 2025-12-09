@extends('layouts.app')

@section('content')
<h3>Product Details</h3>

<div class="card">
    <div class="card-body">

        <h4>{{ $product->name }}</h4>
        <p class="mb-1"><strong>Price:</strong> ₹{{ number_format($product->price, 2) }}</p>
        <p class="mb-1"><strong>Stock:</strong> {{ $product->stock }}</p>

        @if($product->description)
        <p class="mt-2"><strong>Description:</strong><br>{{ $product->description }}</p>
        @endif

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mt-3">Back</a>
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning mt-3">Edit</a>

    </div>
</div>
@endsection
