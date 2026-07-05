@extends('layouts.app')

@section('title', 'Returns & Refunds - Tanaar')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <h1 class="mb-4" style="color: var(--dark-color); font-weight: bold;">Returns & Refunds</h1>
            
            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                <h3 style="color: var(--primary-color); font-weight: 600; margin-bottom: 20px;">
                    <i class="bi bi-arrow-counterclockwise"></i> Return Policy
                </h3>
                
                <div class="mb-4">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 15px;">30-Day Money-Back Guarantee</h5>
                    <p style="color: var(--secondary-color); line-height: 1.8;">
                        We offer a 30-day return policy on all items. If you're not completely satisfied with your purchase, 
                        you can return it for a full refund or exchange within 30 days of delivery.
                    </p>
                </div>

                <div class="mb-4">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 15px;">Return Conditions</h5>
                    <ul style="color: var(--secondary-color); line-height: 2;">
                        <li>Items must be unused and in original packaging</li>
                        <li>All tags and labels must be attached</li>
                        <li>Items must be in the same condition as received</li>
                        <li>Proof of purchase (order number) is required</li>
                    </ul>
                </div>

                <hr style="border: 1px solid #e2e8f0; margin: 30px 0;">

                <h3 style="color: var(--primary-color); font-weight: 600; margin-bottom: 20px;">
                    <i class="bi bi-currency-dollar"></i> Refund Process
                </h3>

                <div class="mb-4">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 15px;">Step 1: Request a Return</h5>
                    <p style="color: var(--secondary-color);">Contact us via email or use the contact form with your order number and reason for return.</p>
                </div>

                <div class="mb-4">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 15px;">Step 2: Ship the Item</h5>
                    <p style="color: var(--secondary-color);">We'll provide you with a return shipping label. Package the item securely and send it back to us.</p>
                </div>

                <div class="mb-4">
                    <h5 style="color: var(--dark-color); font-weight: 600; margin-bottom: 15px;">Step 3: Receive Refund</h5>
                    <p style="color: var(--secondary-color);">Once we receive and inspect the item, we'll process your refund within 5-7 business days. The refund will be issued to your original payment method.</p>
                </div>

                <hr style="border: 1px solid #e2e8f0; margin: 30px 0;">

                <h3 style="color: var(--primary-color); font-weight: 600; margin-bottom: 20px;">
                    <i class="bi bi-exclamation-triangle"></i> Important Notes
                </h3>

                <div class="mb-3">
                    <p style="color: var(--secondary-color);"><strong>Non-Returnable Items:</strong> Customized or personalized items cannot be returned unless they are defective.</p>
                </div>

                <div class="mb-3">
                    <p style="color: var(--secondary-color);"><strong>Return Shipping:</strong> Return shipping costs are the responsibility of the customer, unless the item is defective or incorrect.</p>
                </div>

                <div class="mb-3">
                    <p style="color: var(--secondary-color);"><strong>Exchanges:</strong> We currently do not offer direct exchanges. Please return the item and place a new order.</p>
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('contact.show') }}" class="btn btn-primary-custom me-3">
                        <i class="bi bi-envelope"></i> Start Return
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


