@extends('layouts.app')

@section('title', 'Shipping Information - Tanaar')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <h1 class="mb-4" style="color: var(--dark-color); font-weight: bold;">Shipping Information</h1>
            
            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                <h3 style="color: var(--primary-color); font-weight: 600; margin-bottom: 20px;">
                    <i class="bi bi-truck"></i> Delivery Options
                </h3>
                
                <div class="mb-4">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 15px;">Standard Shipping</h5>
                    <ul style="color: var(--secondary-color); line-height: 2;">
                        <li>Delivery Time: 5-7 business days</li>
                        <li>Cost: $5.99 (Free for orders over $50)</li>
                        <li>Tracking: Included</li>
                        <li>Available: Worldwide</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 15px;">Express Shipping</h5>
                    <ul style="color: var(--secondary-color); line-height: 2;">
                        <li>Delivery Time: 2-3 business days</li>
                        <li>Cost: $12.99</li>
                        <li>Tracking: Included with SMS updates</li>
                        <li>Available: Selected countries</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 15px;">Overnight Shipping</h5>
                    <ul style="color: var(--secondary-color); line-height: 2;">
                        <li>Delivery Time: Next business day</li>
                        <li>Cost: $24.99</li>
                        <li>Tracking: Real-time tracking</li>
                        <li>Available: Major cities only</li>
                    </ul>
                </div>

                <hr style="border: 1px solid #e2e8f0; margin: 30px 0;">

                <h3 style="color: var(--primary-color); font-weight: 600; margin-bottom: 20px;">
                    <i class="bi bi-info-circle"></i> Important Information
                </h3>

                <div class="mb-3">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 10px;">Processing Time</h5>
                    <p style="color: var(--secondary-color);">All orders are processed within 1-2 business days. Orders placed on weekends or holidays will be processed on the next business day.</p>
                </div>

                <div class="mb-3">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 10px;">Tracking Your Order</h5>
                    <p style="color: var(--secondary-color);">Once your order ships, you'll receive a tracking number via email. You can track your package in real-time using the provided tracking link.</p>
                </div>

                <div class="mb-3">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 10px;">International Shipping</h5>
                    <p style="color: var(--secondary-color);">We ship to most countries worldwide. International orders may be subject to customs fees and import taxes, which are the responsibility of the customer.</p>
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('contact.show') }}" class="btn btn-primary-custom me-3">
                        <i class="bi bi-envelope"></i> Contact Us
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-custom">
                        <i class="bi bi-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


