@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: var(--dark-color);">
                <i class="bi bi-graph-up"></i> Sales Reports
            </h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm" style="border-left: 4px solid var(--primary-color);">
                <div class="card-body">
                    <h6 class="text-muted">Total Revenue</h6>
                    <h3 style="color: var(--primary-color);">${{ number_format($totalRevenue, 2) }}</h3>
                    <small class="text-muted">From delivered orders</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders by Status -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: var(--accent-color); color: var(--dark-color);">
                    <h5 class="mb-0">Orders by Status</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ordersByStatus as $status)
                            <tr>
                                <td>
                                    <span class="badge 
                                        @if($status->status === 'pending') bg-warning
                                        @elseif($status->status === 'processing') bg-info
                                        @elseif($status->status === 'shipped') bg-primary
                                        @elseif($status->status === 'delivered') bg-success
                                        @else bg-danger @endif
                                    ">
                                        {{ ucfirst($status->status) }}
                                    </span>
                                </td>
                                <td><strong>{{ $status->count }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: var(--accent-color); color: var(--dark-color);">
                    <h5 class="mb-0">Top 10 Best Selling Products</h5>
                </div>
                <div class="card-body">
                    @if($topProducts->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead style="background-color: #f8f9fa;">
                                <tr>
                                    <th>Rank</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Units Sold</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topProducts as $key => $item)
                                <tr>
                                    <td><strong>#{{ $key + 1 }}</strong></td>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->product->category }}</td>
                                    <td>${{ number_format($item->product->price, 2) }}</td>
                                    <td><span class="badge bg-primary">{{ $item->total_sold }}</span></td>
                                    <td>${{ number_format($item->product->price * $item->total_sold, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-center text-muted py-4">No sales data available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
