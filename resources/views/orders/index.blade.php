@extends('layouts.app')

@section('title', 'My Orders - Tanaar')

@section('content')
    <div class="container mt-5 mb-5">
        <h1 class="mb-4" style="color: var(--dark-color); font-weight: bold;">My Orders</h1>

        @if($orders->isEmpty())
            <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <i class="bi bi-box" style="font-size: 4rem; color: var(--primary-color); margin-bottom: 20px; display: block;"></i>
                <h3 style="color: var(--secondary-color); margin-bottom: 15px;">No orders yet</h3>
                <p style="color: #666; margin-bottom: 25px;">Start exploring and place your first order!</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary-custom">Shop Now</a>
            </div>
        @else
            <div class="row">
                @foreach($orders as $order)
                    <div class="col-md-12 mb-4">
                        <div style="background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <h5 style="color: var(--dark-color); font-weight: bold; margin-bottom: 5px;">Order #{{ $order->id }}</h5>
                                    <p style="color: #666; margin: 0; font-size: 0.9rem;">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p style="color: #666; margin: 0; font-size: 0.9rem;">Items: {{ $order->items->count() }}</p>
                                    <p style="color: var(--primary-color); font-weight: 600; margin: 5px 0 0 0;">{{ $order->total_amount }} $</p>
                                </div>
                                <div class="col-md-3">
                                    <span class="stock-badge @if($order->status == 'delivered') stock-in @elseif($order->status == 'cancelled') stock-out @else stock-in @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <div class="col-md-3 text-right">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-custom" style="padding: 8px 15px; font-size: 0.9rem;">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <nav aria-label="Page navigation" class="mt-4">
                    {{ $orders->render() }}
                </nav>
            @endif
        @endif
    </div>
@endsection
