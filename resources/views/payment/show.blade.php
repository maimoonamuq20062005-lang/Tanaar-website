@extends('layouts.app')

@section('title', 'Payment - Order #' . $order->id)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: var(--primary-color); color: #000000;">
                    <h3 class="mb-0">
                        <i class="bi bi-credit-card"></i> Payment for Order #{{ $order->id }}
                    </h3>
                </div>
                
                <div class="card-body">
                    <!-- Order Summary -->
                    <div class="alert alert-info mb-4">
                        <h5 class="alert-heading">Order Summary</h5>
                        <p class="mb-0"><strong>Total Amount Due:</strong> <span style="font-size: 1.5rem; color: var(--primary-color);">${{ number_format($order->total_amount, 2) }}</span></p>
                    </div>

                    <!-- Order Items -->
                    <div class="mb-4">
                        <h5 style="color: var(--dark-color);">Items in Order</h5>
                        <table class="table table-sm">
                            <thead style="background-color: var(--accent-color);">
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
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
                            </tbody>
                        </table>
                    </div>

                    <!-- Payment Form -->
                    <form method="POST" action="{{ route('payment.process', $order->id) }}" class="mt-5">
                        @csrf
                        
                        <h5 style="color: var(--dark-color);" class="mb-4">Payment Information</h5>

                        <div class="mb-3">
                            <label for="card_holder" class="form-label">Card Holder Name *</label>
                            <input type="text" class="form-control @error('card_holder') is-invalid @enderror" 
                                   id="card_holder" name="card_holder" placeholder="John Doe" required>
                            @error('card_holder')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="card_number" class="form-label">Card Number *</label>
                            <input type="text" class="form-control @error('card_number') is-invalid @enderror" 
                                   id="card_number" name="card_number" placeholder="1234 5678 9012 3456" 
                                   maxlength="16" inputmode="numeric" required>
                            @error('card_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Enter 16 digits only (no spaces)</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expiry" class="form-label">Expiry Date (MM/YY) *</label>
                                    <input type="text" class="form-control @error('expiry') is-invalid @enderror" 
                                           id="expiry" name="expiry" placeholder="12/25" maxlength="5" required>
                                    @error('expiry')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cvv" class="form-label">CVV *</label>
                                    <input type="text" class="form-control @error('cvv') is-invalid @enderror" 
                                           id="cvv" name="cvv" placeholder="123" maxlength="3" inputmode="numeric" required>
                                    @error('cvv')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-4">
                            <i class="bi bi-info-circle"></i>
                            <strong>Test Card Numbers:</strong><br>
                            Valid: 4532-1234-5678-9010<br>
                            Expiry: Any future date (MM/YY)<br>
                            CVV: Any 3 digits
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary-custom btn-lg">
                                <i class="bi bi-check-circle"></i> Process Payment - ${{ number_format($order->total_amount, 2) }}
                            </button>
                        </div>
                    </form>

                    <!-- Cancel Button -->
                    <form method="POST" action="{{ route('payment.cancel', $order->id) }}" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary w-100" 
                                onclick="return confirm('Are you sure you want to cancel this order?');">
                            <i class="bi bi-x-circle"></i> Cancel Order
                        </button>
                    </form>

                    <p class="text-muted text-center mt-4">
                        <i class="bi bi-shield-lock"></i> Your payment information is secure and encrypted.
                    </p>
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
