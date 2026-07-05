@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid my-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 style="color: var(--dark-color);">
                <i class="bi bi-speedometer2"></i> Admin Dashboard
            </h1>
            <p class="text-muted">Welcome back, {{ auth()->user()->first_name }}!</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm" style="border-left: 4px solid var(--primary-color);">
                <div class="card-body">
                    <h6 class="text-muted">Total Users</h6>
                    <h3 style="color: var(--primary-color);">{{ $totalUsers }}</h3>
                    <small class="text-muted">Registered users</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm" style="border-left: 4px solid var(--secondary-color);">
                <div class="card-body">
                    <h6 class="text-muted">Total Products</h6>
                    <h3 style="color: var(--secondary-color);">{{ $totalProducts }}</h3>
                    <small class="text-muted">In catalog</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm" style="border-left: 4px solid #28a745;">
                <div class="card-body">
                    <h6 class="text-muted">Total Orders</h6>
                    <h3 style="color: #28a745;">{{ $totalOrders }}</h3>
                    <small class="text-muted">All time</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm" style="border-left: 4px solid #ffc107;">
                <div class="card-body">
                    <h6 class="text-muted">Total Revenue</h6>
                    <h3 style="color: #ffc107;">${{ number_format($totalRevenue, 2) }}</h3>
                    <small class="text-muted">Delivered orders</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h5 style="color: var(--dark-color);" class="mb-3">Quick Actions</h5>
            <div class="btn-group" role="group">
                <a href="{{ route('admin.users') }}" class="btn btn-outline-primary">
                    <i class="bi bi-people"></i> Manage Users
                </a>
                <a href="{{ route('admin.products') }}" class="btn btn-outline-primary">
                    <i class="bi bi-box"></i> Manage Products
                </a>
                <a href="{{ route('admin.orders') }}" class="btn btn-outline-primary">
                    <i class="bi bi-bag"></i> View Orders
                </a>
                <a href="{{ route('admin.reports') }}" class="btn btn-outline-primary">
                    <i class="bi bi-graph-up"></i> View Reports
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
                        <i class="bi bi-clock-history"></i> Recent Orders ({{ $pendingOrders }} Pending)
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
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td>{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                                    <td>${{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($order->status === 'pending') bg-warning
                                            @elseif($order->status === 'processing') bg-info
                                            @elseif($order->status === 'shipped') bg-primary
                                            @elseif($order->status === 'delivered') bg-success
                                            @else bg-danger @endif
                                        ">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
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
