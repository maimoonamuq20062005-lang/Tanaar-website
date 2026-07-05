@extends('layouts.app')

@section('title', 'Seller Dashboard')

@section('content')
<div class="container-fluid my-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 style="color: var(--dark-color);">
                <i class="bi bi-shop"></i> Seller Dashboard
            </h1>
            <p class="text-muted">Welcome, {{ auth()->user()->first_name }}!</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm" style="border-left: 4px solid var(--primary-color);">
                <div class="card-body">
                    <h6 class="text-muted">Your Products</h6>
                    <h3 style="color: var(--primary-color);">{{ $products }}</h3>
                    <small class="text-muted">Listed products</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm" style="border-left: 4px solid var(--secondary-color);">
                <div class="card-body">
                    <h6 class="text-muted">Total Orders</h6>
                    <h3 style="color: var(--secondary-color);">{{ $orders->count() }}</h3>
                    <small class="text-muted">Items sold</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm" style="border-left: 4px solid #28a745;">
                <div class="card-body">
                    <h6 class="text-muted">Total Revenue</h6>
                    <h3 style="color: #28a745;">${{ number_format($totalRevenue, 2) }}</h3>
                    <small class="text-muted">From delivered orders</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h5 style="color: var(--dark-color);" class="mb-3">Quick Actions</h5>
            <div class="btn-group" role="group">
                <a href="{{ route('seller.products') }}" class="btn btn-outline-primary">
                    <i class="bi bi-box"></i> My Products
                </a>
                <a href="{{ route('seller.products.create') }}" class="btn btn-outline-primary">
                    <i class="bi bi-plus-circle"></i> Add Product
                </a>
                <a href="{{ route('seller.orders') }}" class="btn btn-outline-primary">
                    <i class="bi bi-bag"></i> View Orders
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: var(--accent-color); color: var(--dark-color);">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> Recent Orders
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentOrders->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead style="background-color: #f8f9fa;">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                <tr>
                                    <td><strong>#{{ $order->order_id }}</strong></td>
                                    <td>{{ $order->order->user->first_name }} {{ $order->order->user->last_name }}</td>
                                    <td>${{ number_format($order->order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($order->order->status === 'pending') bg-warning
                                            @elseif($order->order->status === 'processing') bg-info
                                            @elseif($order->order->status === 'shipped') bg-primary
                                            @elseif($order->order->status === 'delivered') bg-success
                                            @else bg-danger @endif
                                        ">
                                            {{ ucfirst($order->order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->order->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('seller.orders.show', $order->order_id) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-center text-muted py-4">No orders yet</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-outline-primary {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }
    .btn-outline-primary:hover {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
</style>
@endsection
