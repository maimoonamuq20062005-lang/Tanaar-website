@extends('layouts.app')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: var(--dark-color);">
                <i class="bi bi-bag-check"></i> Order #{{ $order->id }}
            </h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('seller.orders') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header" style="background-color: var(--accent-color); color: var(--dark-color);">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead style="background-color: #f8f9fa;">
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                                <tr style="border-top: 2px solid #ddd;">
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong style="color: var(--primary-color); font-size: 1.2rem;">${{ number_format($order->total_amount, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header" style="background-color: var(--accent-color); color: var(--dark-color);">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $order->user->first_name }} {{ $order->user->last_name }}</p>
                    <p><strong>Email:</strong> {{ $order->user->email }}</p>
                    <p><strong>Phone:</strong> {{ $order->user->phone }}</p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header" style="background-color: var(--accent-color); color: var(--dark-color);">
                    <h5 class="mb-0">Shipping Details</h5>
                </div>
                <div class="card-body">
                    <p><strong>Status:</strong>
                        <span class="badge 
                            @if($order->status === 'pending') bg-warning
                            @elseif($order->status === 'processing') bg-info
                            @elseif($order->status === 'shipped') bg-primary
                            @elseif($order->status === 'delivered') bg-success
                            @else bg-danger @endif
                        ">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p><strong>Address:</strong></p>
                    <p>{{ $order->shipping_address }}</p>
                    <hr>
                    <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                    <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i A') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
