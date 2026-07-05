@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' - Tanaar')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-8">
                <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h2 style="color: var(--dark-color); font-weight: bold; margin-bottom: 25px;">Order #{{ $order->id }}</h2>
                    
                    <div style="background: var(--accent-color); padding: 20px; border-radius: 10px; margin-bottom: 25px;">
                        <div class="row">
                            <div class="col-md-6">
                                <p style="margin: 0; color: #666;"><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                                <p style="margin: 10px 0 0 0; color: #666;"><strong>Status:</strong> <span class="stock-badge stock-in">{{ ucfirst($order->status) }}</span></p>
                            </div>
                            <div class="col-md-6" style="text-align: right;">
                                <p style="margin: 0; color: #666;"><strong>Total Amount:</strong></p>
                                <p style="margin: 5px 0 0 0; color: var(--primary-color); font-size: 1.5rem; font-weight: bold;">${{ number_format($order->total_amount, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <h3 style="color: var(--dark-color); font-weight: bold; margin-bottom: 15px;">Order Items</h3>
                    @foreach($order->items as $item)
                        <div style="background: var(--accent-color); padding: 15px; border-radius: 10px; margin-bottom: 15px;">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="{{ $item->product->image ? asset($item->product->image) : asset('assets/images/placeholder.jpg') }}" 
                                         alt="{{ $item->product->name }}" style="width: 100%; height: 80px; object-fit: cover; border-radius: 8px;">
                                </div>
                                <div class="col-md-6">
                                    <h5 style="color: var(--dark-color); font-weight: bold; margin: 0;">{{ $item->product->name }}</h5>
                                    <p style="color: #666; margin: 5px 0 0 0;">{{ $item->product->category }}</p>
                                </div>
                                <div class="col-md-4" style="text-align: right;">
                                    <p style="margin: 0; color: #666;">Qty: <strong>{{ $item->quantity }}</strong></p>
                                    <p style="margin: 5px 0 0 0; color: var(--primary-color); font-weight: 600;">{{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <h3 style="color: var(--dark-color); font-weight: bold; margin-bottom: 15px;">Shipping Information</h3>
                    <p style="color: #666; white-space: pre-wrap; margin: 0;">{{ $order->shipping_address }}</p>
                    <p style="color: #666; margin-top: 15px; margin-bottom: 0;"><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                </div>
            </div>

            <div class="col-md-4">
                <div style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); 
                            color: #000000; padding: 30px; border-radius: 15px;">
                    <h3 style="margin-bottom: 20px; font-weight: bold;">Order Summary</h3>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.3);">
                        <span>Subtotal:</span>
                        <span>${{ number_format($order->total_amount - 10, 2) }}</span>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.3);">
                        <span>Shipping:</span>
                        <span>$10.00</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 25px; font-size: 1.2rem; font-weight: bold;">
                        <span>Total:</span>
                        <span>${{ number_format($order->total_amount, 2) }}</span>
                    </div>

                    <div style="background: rgba(255,255,255,0.2); padding: 15px; border-radius: 8px;">
                        <p style="margin: 0 0 10px 0; font-weight: 600;">Order Status</p>
                        @if($order->status == 'pending')
                            <p style="margin: 0; font-size: 0.9rem;">Your order is being processed. We'll ship it soon!</p>
                        @elseif($order->status == 'processing')
                            <p style="margin: 0; font-size: 0.9rem;">Your order is being prepared for shipment.</p>
                        @elseif($order->status == 'shipped')
                            <p style="margin: 0; font-size: 0.9rem;">Your order is on the way!</p>
                        @elseif($order->status == 'delivered')
                            <p style="margin: 0; font-size: 0.9rem;">Your order has been delivered. Thank you for shopping with us!</p>
                        @elseif($order->status == 'cancelled')
                            <p style="margin: 0; font-size: 0.9rem;">This order has been cancelled.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('orders.index') }}" class="btn btn-outline-custom">← Back to Orders</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-custom ms-2">Continue Shopping</a>
        </div>
    </div>
@endsection
