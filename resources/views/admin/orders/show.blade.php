@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Order Details</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Order Information</h5>

            <p><strong>Order ID:</strong> {{ $order->id }}</p>
            <p><strong>User:</strong> {{ $order->user->name ?? 'Guest User' }}</p>
            <p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Order Items</h5>

            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Price (₹)</th>
                        <th>Quantity</th>
                        <th>Subtotal (₹)</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total Amount:</th>
                        <th>₹{{ number_format($order->total_amount, 2) }}</th>
                    </tr>
                </tfoot>
            </table>

            <a href="{{ route('admin.orders') }}" class="btn btn-secondary mt-3">Back to Orders</a>
        </div>
    </div>
</div>
@endsection
