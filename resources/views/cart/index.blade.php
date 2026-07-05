@extends('layouts.app')

@section('title', 'Shopping Cart - Tanaar')

@section('content')
    <div class="container mt-5 mb-5">
        <h1 class="mb-4" style="color: var(--dark-color); font-weight: bold;">Shopping Cart</h1>

        @if(empty($items) || count($items) === 0)
            <div style="text-align: center; padding: 60px 20px;">
                <i class="bi bi-cart-x" style="font-size: 4rem; color: var(--primary-color); margin-bottom: 20px; display: block;"></i>
                <h3 style="color: var(--secondary-color); margin-bottom: 15px;">Your cart is empty</h3>
                <p style="color: #666; margin-bottom: 25px;">Explore our collection and add some beautiful handmade items!</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary-custom">Start Shopping</a>
            </div>
        @else
            <div class="row">
                <div class="col-md-8">
                    @foreach($items as $item)
                        <div class="cart-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="{{ $item->product->image ? asset($item->product->image) : asset('assets/images/placeholder.jpg') }}" 
                                         alt="{{ $item->product->name }}" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px;">
                                </div>
                                <div class="col-md-4">
                                    <h5 style="color: var(--dark-color); font-weight: bold;">{{ $item->product->name }}</h5>
                                    <p style="color: #666; margin: 0;">{{ $item->product->category }}</p>
                                </div>
                                <div class="col-md-2">
                                    <p style="color: var(--primary-color); font-size: 1.2rem; font-weight: bold; margin: 0;">
                                        ${{ number_format($item->product->price, 2) }}
                                    </p>
                                </div>
                                <div class="col-md-2">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" 
                                               class="form-control form-control-custom" style="width: 70px;" onchange="this.form.submit();">
                                    </form>
                                </div>
                                <div class="col-md-2 text-right">
                                    <p style="color: var(--dark-color); font-weight: bold; margin: 0;">
                                        ${{ number_format($item->product->price * $item->quantity, 2) }}
                                    </p>
                                </div>
                            </div>
                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--accent-color);">
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm" style="color: #dc3545; background: #f8d7da; border: none; padding: 5px 15px; border-radius: 5px;">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach

                    <div style="text-align: center; margin-top: 20px;">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-custom">Continue Shopping</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); 
                                color: #000000; padding: 30px; border-radius: 15px; position: sticky; top: 20px;">
                        <h3 style="margin-bottom: 20px; font-weight: bold;">Order Summary</h3>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.3);">
                            <span>Subtotal:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.3);">
                            <span>Shipping:</span>
                            <span>$10.00</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 25px; font-size: 1.2rem; font-weight: bold;">
                            <span>Total:</span>
                            <span>${{ number_format($total + 10, 2) }}</span>
                        </div>

                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label style="font-weight: 600;">Shipping Address</label>
                                <textarea name="shipping_address" class="form-control form-control-custom" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.5); color: #000000;" 
                                          rows="3" required placeholder="Enter your shipping address">{{ auth()->user()->address }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label style="font-weight: 600;">Payment Method</label>
                                <select name="payment_method" class="form-control form-control-custom" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.5); color: #000000;" required>
                                    <option value="" style="background: var(--dark-color); color: #ffffffff;">Select payment method</option>
                                    <option value="credit_card" style="background: var(--dark-color); color: #ffffffff;">Credit Card</option>
                                    <option value="debit_card" style="background: var(--dark-color); color: #ffffffff;">Debit Card</option>
                                    <option value="bank_transfer" style="background: var(--dark-color); color: #ffffffff;">Bank Transfer</option>
                                </select>
                            </div>

                            <button type="submit" class="btn w-100" style="background: white; color: var(--primary-color); font-weight: 600; padding: 12px; border: none; border-radius: 8px;">
                                Proceed to Checkout
                            </button>
                        </form>

                        <form action="{{ route('cart.clear') }}" method="POST" style="margin-top: 15px;">
                            @csrf
                            <button type="submit" class="btn w-100" style="background: rgba(255,255,255,0.2); color: #000000; font-weight: 600; padding: 10px; border: none; border-radius: 8px;">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
