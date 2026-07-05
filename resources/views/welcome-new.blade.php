@extends('layouts.app')

@section('title', 'Welcome - Tanaar Store')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background-image: url('{{ asset('assets/images/banner.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
        <div class="container">
            <h1 style="color: #FFFFFF;">Tanaar</h1>
            <p style="color: #FFFFFF;">Discover Unique, Beautiful & Authentic Handcrafted Items</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary-custom btn-lg me-2">
                <i class="bi bi-shop"></i> Start Shopping
            </a>
            <a href="#featured" class="btn btn-outline-custom btn-lg" style="color: #FFFFFF; border-color: #FFFFFF;">
                <i class="bi bi-arrow-down"></i> Explore
            </a>
        </div>
    </section>

    <!-- Featured Products - Horizontal Scrollable Row -->
    <section id="featured" class="container mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: var(--dark-color); font-weight: bold; margin: 0;">Featured Products</h2>
            <div class="scroll-buttons">
                <button class="btn btn-sm btn-outline-secondary scroll-left" onclick="scrollProducts('left')">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="btn btn-sm btn-outline-secondary scroll-right" onclick="scrollProducts('right')">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
        <div class="products-scroll-container" id="productsScroll">
            <div class="products-scroll-wrapper">
                @forelse($featuredProducts as $product)
                    <div class="product-card-scroll">
                        <img src="{{ $product->image ? asset($product->image) : asset('assets/images/placeholder.jpg') }}" 
                             alt="{{ $product->name }}" class="product-img-scroll">
                        <div class="product-body-scroll">
                            <span class="product-category">{{ $product->category }}</span>
                            <h5 class="product-name">{{ $product->name }}</h5>
                            <p class="product-description">{{ Str::limit($product->description, 60) }}</p>
                            <div class="product-price">${{ number_format($product->price, 2) }}</div>
                            <div class="product-stock">
                                <span class="stock-badge @if($product->stock > 0) stock-in @else stock-out @endif">
                                    {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary-custom w-100">
                                <i class="bi bi-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p style="color: var(--secondary-color); font-size: 1.1rem;">No products available yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Categories Section - Horizontal Scrollable -->
    <section id="categories" class="container mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: var(--dark-color); font-weight: bold; margin: 0;">Shop by Category</h2>
            <div class="scroll-buttons">
                <button class="btn btn-sm btn-outline-secondary scroll-left" onclick="scrollCategories('left')">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="btn btn-sm btn-outline-secondary scroll-right" onclick="scrollCategories('right')">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
        <div class="categories-scroll-container" id="categoriesScroll">
            <div class="categories-scroll-wrapper">
                @forelse($categories as $category)
                    <a href="{{ route('category', $category) }}" 
                       class="category-card-scroll">
                        <div class="category-icon">
                            <i class="bi bi-tag-fill"></i>
                        </div>
                        <h5 class="category-name">{{ $category }}</h5>
                        <p class="category-count">
                            {{ \App\Models\Product::where('category', $category)->count() }} Products
                        </p>
                    </a>
                @empty
                    <div class="col-12 text-center">
                        <p style="color: var(--secondary-color); font-size: 1.1rem;">No categories available.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="container mb-5">
        <h2 class="text-center mb-5" style="color: var(--dark-color); font-weight: bold;">Why Choose Us</h2>
        <div class="row">
            <div class="col-md-3 mb-4 text-center">
                <div style="font-size: 3rem; color: #e17f93; margin-bottom: 15px;">
                    <i class="bi bi-hand-thumbs-up"></i>
                </div>
                <h5 style="color: var(--dark-color); font-weight: bold;">100% Handmade</h5>
                <p>All items are crafted by hand with attention to detail</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <div style="font-size: 3rem; color: #e17f93; margin-bottom: 15px;">
                    <i class="bi bi-rocket"></i>
                </div>
                <h5 style="color: var(--dark-color); font-weight: bold;">Fast Shipping</h5>
                <p>Quick and reliable shipping to your doorstep</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <div style="font-size: 3rem; color: #e17f93; margin-bottom: 15px;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h5 style="color: var(--dark-color); font-weight: bold;">Secure Payment</h5>
                <p>Safe and encrypted payment processing</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <div style="font-size: 3rem; color: #e17f93; margin-bottom: 15px;">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </div>
                <h5 style="color: var(--dark-color); font-weight: bold;">Easy Returns</h5>
                <p>Hassle-free returns within 30 days</p>
            </div>
        </div>
    </section>

    <style>
        /* Horizontal Scrollable Products */
        .products-scroll-container {
            overflow-x: auto;
            overflow-y: hidden;
            padding: 20px 0;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: var(--primary-color) var(--accent-color);
        }

        .products-scroll-container::-webkit-scrollbar {
            height: 8px;
        }

        .products-scroll-container::-webkit-scrollbar-track {
            background: var(--accent-color);
            border-radius: 10px;
        }

        .products-scroll-container::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        .products-scroll-wrapper {
            display: flex;
            gap: 20px;
            padding-bottom: 10px;
        }

        .product-card-scroll {
            min-width: 280px;
            max-width: 280px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card-scroll:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .product-img-scroll {
            width: 100%;
            height: 140px;
            object-fit: cover;
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--primary-color) 100%);
        }

        .product-body-scroll {
            padding: 12px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-body-scroll .product-name {
            font-size: 1rem;
            margin-bottom: 5px;
        }
        
        .product-body-scroll .product-description {
            font-size: 0.85rem;
            margin-bottom: 8px;
        }
        
        .product-body-scroll .product-price {
            font-size: 1.3rem;
            margin-bottom: 8px;
        }
        
        .product-body-scroll .btn {
            padding: 8px;
            font-size: 0.9rem;
        }

        .scroll-buttons {
            display: flex;
            gap: 10px;
        }

        /* Categories Section - Horizontal Scrollable */
        .categories-scroll-container {
            overflow-x: auto;
            overflow-y: hidden;
            padding: 20px 0;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: var(--primary-color) var(--accent-color);
        }

        .categories-scroll-container::-webkit-scrollbar {
            height: 8px;
        }

        .categories-scroll-container::-webkit-scrollbar-track {
            background: var(--accent-color);
            border-radius: 10px;
        }

        .categories-scroll-container::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        .categories-scroll-wrapper {
            display: flex;
            gap: 20px;
            padding-bottom: 10px;
        }

        .category-card-scroll {
            min-width: 200px;
            max-width: 200px;
            display: block;
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            text-align: center;
            text-decoration: none;
            color: var(--dark-color);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .category-card-scroll:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            border-color: var(--primary-color);
            color: var(--dark-color);
            text-decoration: none;
        }

        .category-icon {
            font-size: 3rem;
            color: #e17f93;
            margin-bottom: 15px;
        }

        .category-name {
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--dark-color);
            font-size: 1rem;
        }

        .category-count {
            color: #666;
            font-size: 0.85rem;
            margin: 0;
        }
    </style>

    <script>
        function scrollProducts(direction) {
            const container = document.getElementById('productsScroll');
            const scrollAmount = 300;
            if (direction === 'left') {
                container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }

        function scrollCategories(direction) {
            const container = document.getElementById('categoriesScroll');
            const scrollAmount = 250;
            if (direction === 'left') {
                container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }

        // Auto-scroll functionality
        document.addEventListener('DOMContentLoaded', function() {
            const productsContainer = document.getElementById('productsScroll');
            const categoriesContainer = document.getElementById('categoriesScroll');
            
            let productsAutoScroll;
            let categoriesAutoScroll;
            let productsPaused = false;
            let categoriesPaused = false;

            // Auto-scroll products
            function startProductsAutoScroll() {
                productsAutoScroll = setInterval(() => {
                    if (!productsPaused && productsContainer) {
                        productsContainer.scrollBy({ left: 1, behavior: 'auto' });
                        
                        // Reset to start when reaching the end
                        if (productsContainer.scrollLeft >= productsContainer.scrollWidth - productsContainer.clientWidth - 1) {
                            productsContainer.scrollTo({ left: 0, behavior: 'auto' });
                        }
                    }
                }, 20); // Scroll every 20ms for smooth movement
            }

            // Auto-scroll categories
            function startCategoriesAutoScroll() {
                categoriesAutoScroll = setInterval(() => {
                    if (!categoriesPaused && categoriesContainer) {
                        categoriesContainer.scrollBy({ left: 1, behavior: 'auto' });
                        
                        // Reset to start when reaching the end
                        if (categoriesContainer.scrollLeft >= categoriesContainer.scrollWidth - categoriesContainer.clientWidth - 1) {
                            categoriesContainer.scrollTo({ left: 0, behavior: 'auto' });
                        }
                    }
                }, 20); // Scroll every 20ms for smooth movement
            }

            // Pause on hover
            if (productsContainer) {
                productsContainer.addEventListener('mouseenter', () => {
                    productsPaused = true;
                });
                productsContainer.addEventListener('mouseleave', () => {
                    productsPaused = false;
                });
            }

            if (categoriesContainer) {
                categoriesContainer.addEventListener('mouseenter', () => {
                    categoriesPaused = true;
                });
                categoriesContainer.addEventListener('mouseleave', () => {
                    categoriesPaused = false;
                });
            }

            // Start auto-scrolling
            startProductsAutoScroll();
            startCategoriesAutoScroll();
        });
    </script>
@endsection
