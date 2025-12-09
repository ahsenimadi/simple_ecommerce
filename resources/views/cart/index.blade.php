@extends('layouts.front')
@section('content')
<div class="container">
    <h1>Your Shopping Cart</h1>
    @if(count($cart) > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart as $id => $details)
            @php $total += $details['price'] * $details['quantity'] @endphp
            <tr>
                <td>{{ $details['name'] }}</td>
                <td>{{ $details['quantity'] }}</td>
                <td>${{ $details['price'] }}</td>
                <td>${{ $details['price'] * $details['quantity'] }}</td>
                <td>
                    <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Remove</a>
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                <td colspan="2"><strong>${{ $total }}</strong></td>
            </tr>
        </tbody>
    </table>
    <form method="POST" action="{{ route('checkout') }}">
        @csrf
        <button type="submit" class="btn btn-primary">Proceed to Checkout</button>
    </form>
    @else
    <p>Your cart is empty.</p>
    @endif
</div>
@endsection