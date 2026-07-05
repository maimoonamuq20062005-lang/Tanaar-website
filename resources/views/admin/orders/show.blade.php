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
            <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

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

            <div class="card shadow-sm mb-4">
                <div class="card-header" style="background-color: var(--accent-color); color: var(--dark-color);">
                    <h5 class="mb-0">Order Status</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.orders.status', $order->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="pending" @if($order->status === 'pending') selected @endif>Pending</option>
                                <option value="processing" @if($order->status === 'processing') selected @endif>Processing</option>
                                <option value="shipped" @if($order->status === 'shipped') selected @endif>Shipped</option>
                                <option value="delivered" @if($order->status === 'delivered') selected @endif>Delivered</option>
                                <option value="cancelled" @if($order->status === 'cancelled') selected @endif>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100">Update Status</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header" style="background-color: var(--accent-color); color: var(--dark-color);">
                    <h5 class="mb-0">Shipping Details</h5>
                </div>
                <div class="card-body">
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

<style>
    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border: none;
        color: #000000;
        font-weight: 600;
    }
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--dark-color) 100%);
        color: #000000;
    }
</style>
@endsection
