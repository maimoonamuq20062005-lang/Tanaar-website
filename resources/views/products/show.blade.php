@extends('layouts.app')

@section('title', $product->name . ' - Tanaar')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div style="background: white; padding: 0; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; display: flex; align-items: center;">
                    <img src="{{ $product->image ? asset($product->image) : asset('assets/images/placeholder.jpg') }}" 
                         alt="{{ $product->name }}" style="width: 100%; height: 100%; min-height: 500px; object-fit: cover; border-radius: 15px;">
                </div>
            </div>

            <div class="col-md-6">
                <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                    <span class="product-category">{{ $product->category }}</span>
                    <h1 style="color: var(--dark-color); font-weight: bold; margin: 15px 0;">{{ $product->name }}</h1>
                    <p style="color: #000000; font-size: 1.1rem; margin-bottom: 20px;">{{ $product->description }}</p>
                    
                    <div style="margin-bottom: 25px;">
                        <div class="product-price" style="font-size: 2.5rem; margin-bottom: 15px;">${{ number_format($product->price, 2) }}</div>
                        <div class="product-stock" style="margin-bottom: 20px;">
                            <span class="stock-badge @if($product->stock > 0) stock-in @else stock-out @endif">
                                {{ $product->stock > 0 ? 'In Stock (' . $product->stock . ')' : 'Out of Stock' }}
                            </span>
                        </div>
                    </div>

                    @auth
                        @if($product->stock > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-4">
                                @csrf
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="quantity" class="form-label" style="color: var(--dark-color); font-weight: 600;">Quantity</label>
                                        <input type="number" class="form-control form-control-custom" id="quantity" name="quantity" 
                                               value="1" min="1" max="{{ $product->stock }}" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary-custom w-100" style="padding: 12px;">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                        @else
                            <button class="btn btn-outline-custom w-100" disabled style="padding: 12px;">Out of Stock</button>
                        @endif
                    @else
                        <p style="color: var(--secondary-color); margin-bottom: 20px;">
                            <a href="{{ route('login') }}" style="color: var(--primary-color); font-weight: 600;">Login</a> to add items to your cart
                        </p>
                        <a href="{{ route('login') }}" class="btn btn-primary-custom w-100" style="padding: 12px;">Login to Buy</a>
                    @endauth

                    <hr style="border: 1px solid var(--accent-color); margin: 25px 0;">

                    <div style="display: flex; gap: 20px; margin-top: auto;">
                        <div>
                            <i class="bi bi-truck" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            <p style="font-weight: 600; margin-top: 10px;">Fast Shipping</p>
                            <p style="font-size: 0.9rem; color: #666;">Delivery in 3-5 business days</p>
                        </div>
                        <div>
                            <i class="bi bi-shield-check" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            <p style="font-weight: 600; margin-top: 10px;">Secure Payment</p>
                            <p style="font-size: 0.9rem; color: #666;">100% encrypted transaction</p>
                        </div>
                        <div>
                            <i class="bi bi-arrow-counterclockwise" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            <p style="font-weight: 600; margin-top: 10px;">Easy Returns</p>
                            <p style="font-size: 0.9rem; color: #666;">30-day money-back guarantee</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="row mt-5">
            <div class="col-md-10 mx-auto">
                <div style="background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <h2 style="color: var(--dark-color); font-weight: bold; margin-bottom: 20px;">Customer Reviews</h2>

                    @auth
                        <form action="{{ route('review.store', $product->id) }}" method="POST" class="mb-4" style="background: var(--accent-color); padding: 15px; border-radius: 10px;">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" style="color: var(--dark-color); font-weight: 600;">Rating</label>
                                <div class="star-rating">
                                    <input type="radio" id="star5" name="rating" value="5" required>
                                    <label for="star5" class="star">★</label>
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label for="star4" class="star">★</label>
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label for="star3" class="star">★</label>
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label for="star2" class="star">★</label>
                                    <input type="radio" id="star1" name="rating" value="1">
                                    <label for="star1" class="star">★</label>
                                </div>
                                <small id="rating-text" style="color: var(--secondary-color); display: block; margin-top: 5px;"></small>
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label" style="color: var(--dark-color); font-weight: 600;">Your Review</label>
                                <textarea class="form-control form-control-custom" id="comment" name="comment" rows="2" placeholder="Share your thoughts..." required style="font-size: 0.9rem;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary-custom btn-sm">Post Review</button>
                        </form>
                    @else
                        <p style="color: var(--secondary-color); margin-bottom: 15px; font-size: 0.9rem;">
                            <a href="{{ route('login') }}" style="color: var(--primary-color); font-weight: 600;">Login</a> to leave a review
                        </p>
                    @endauth

                    <div style="margin-top: 20px;">
                        @forelse($reviews as $review)
                            <div style="background: var(--accent-color); padding: 12px; border-radius: 8px; margin-bottom: 12px;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px;">
                                    <div>
                                        <strong style="color: var(--dark-color); font-size: 0.95rem;">{{ $review->user->first_name }} {{ $review->user->last_name }}</strong>
                                        <div style="color: #f59e0b; font-size: 0.85rem;">
                                            @for($i = 0; $i < $review->rating; $i++)
                                                ★
                                            @endfor
                                        </div>
                                    </div>
                                    <small style="color: #999; font-size: 0.8rem;">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                                <p style="color: #666; font-size: 0.9rem; margin: 0;">{{ $review->comment }}</p>
                            </div>
                        @empty
                            <p style="color: var(--secondary-color); text-align: center; font-size: 0.9rem;">No reviews yet. Be the first to review!</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn btn-outline-custom">← Back to Products</a>
        </div>
    </div>

    <style>
        /* Star Rating Bar */
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 5px;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #f59e0b;
        }

        .star-rating input[type="radio"]:checked ~ label {
            color: #f59e0b;
        }

        .star-rating input[type="radio"]:checked ~ label,
        .star-rating input[type="radio"]:checked ~ label ~ label {
            color: #f59e0b;
        }

        /* Make cards same height */
        @media (min-width: 768px) {
            .row > .col-md-6:first-child,
            .row > .col-md-6:last-child {
                display: flex;
            }
        }
    </style>

    <script>
        // Star rating text update
        document.querySelectorAll('.star-rating input[type="radio"]').forEach(star => {
            star.addEventListener('change', function() {
                const rating = this.value;
                const texts = {
                    '1': 'Very Poor',
                    '2': 'Poor',
                    '3': 'Average',
                    '4': 'Good',
                    '5': 'Excellent'
                };
                document.getElementById('rating-text').textContent = texts[rating];
            });
        });
    </script>
@endsection
