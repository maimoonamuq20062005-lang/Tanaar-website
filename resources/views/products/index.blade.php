@extends('layouts.app')

@section('title', 'Shop - Tanaar')

@section('content')
    <div class="container mt-5 mb-5">
        <h1 class="mb-4" style="color: var(--dark-color); font-weight: bold;">
            @if(isset($category))
                {{ $category }} Products
            @else
                Our Collection
            @endif
        </h1>
        
        @if(isset($category))
            <div class="mb-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> View All Products
                </a>
            </div>
        @endif
        
        <!-- DataTable for Search/Sort/Filter -->
        <div class="card shadow-sm mb-4" style="border-radius: 15px; padding: 20px;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <label for="searchInput" class="form-label mb-2" style="color: var(--dark-color); font-weight: 600;">
                        <i class="bi bi-search"></i> Search Products
                    </label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search by name, category, or description...">
                </div>
                <div class="col-md-3">
                    <label for="categoryFilter" class="form-label mb-2" style="color: var(--dark-color); font-weight: 600;">
                        <i class="bi bi-funnel"></i> Filter by Category
                    </label>
                    <select id="categoryFilter" class="form-select">
                        <option value="">All Categories</option>
                        @php
                            $allCategories = \App\Models\Product::select('category')->distinct()->pluck('category')->toArray();
                        @endphp
                        @foreach($allCategories as $cat)
                            <option value="{{ $cat }}" @if(isset($category) && $category == $cat) selected @endif>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="sortSelect" class="form-label mb-2" style="color: var(--dark-color); font-weight: 600;">
                        <i class="bi bi-sort-down"></i> Sort By
                    </label>
                    <select id="sortSelect" class="form-select">
                        <option value="name-asc">Name (A-Z)</option>
                        <option value="name-desc">Name (Z-A)</option>
                        <option value="price-asc">Price (Low to High)</option>
                        <option value="price-desc">Price (High to Low)</option>
                        <option value="stock-asc">Stock (Low to High)</option>
                        <option value="stock-desc">Stock (High to Low)</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Products Grid in Cards -->
        <div id="productsContainer" class="row">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3 mb-4 product-card-item" 
                     data-name="{{ strtolower($product->name) }}"
                     data-category="{{ strtolower($product->category) }}"
                     data-description="{{ strtolower($product->description) }}"
                     data-price="{{ $product->price }}"
                     data-stock="{{ $product->stock }}">
                    <div class="product-card-small">
                        <div class="product-img-wrapper">
                            <img src="{{ $product->image ? asset($product->image) : asset('assets/images/placeholder.jpg') }}" 
                                 alt="{{ $product->name }}" 
                                 class="product-img-small">
                            <div class="product-category-badge">{{ $product->category }}</div>
                        </div>
                        <div class="product-body-small">
                            <h6 class="product-name-small" title="{{ $product->name }}">
                                {{ Str::limit($product->name, 30) }}
                            </h6>
                            <p class="product-description-small">
                                {{ Str::limit($product->description, 50) }}
                            </p>
                            <div class="product-price-small">${{ number_format($product->price, 2) }}</div>
                            <div class="product-stock-small">
                                @if($product->stock > 0)
                                    <span class="badge bg-success">In Stock</span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" 
                               class="btn btn-primary-custom-small w-100 mt-2">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p style="color: var(--secondary-color); font-size: 1.1rem;">No products found.</p>
                    <a href="{{ route('home') }}" class="btn btn-outline-custom">Back to Home</a>
                </div>
            @endforelse
        </div>
        
        <!-- No Results Message -->
        <div id="noResults" class="text-center py-5" style="display: none;">
            <p style="color: var(--secondary-color); font-size: 1.1rem;">No products match your search criteria.</p>
        </div>
        
        <!-- Pagination - Next/Previous Only - Always Show -->
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <!-- Previous Button - Always Show -->
                <li class="page-item @if($products->onFirstPage()) disabled @endif">
                    @if($products->onFirstPage())
                        <span class="page-link" tabindex="-1" aria-disabled="true">
                            <i class="bi bi-chevron-left"></i> Previous
                        </span>
                    @else
                        <a class="page-link" href="{{ $products->previousPageUrl() }}">
                            <i class="bi bi-chevron-left"></i> Previous
                        </a>
                    @endif
                </li>
                
                <!-- Next Button - Always Show -->
                <li class="page-item @if(!$products->hasMorePages()) disabled @endif">
                    @if(!$products->hasMorePages())
                        <span class="page-link" tabindex="-1" aria-disabled="true">
                            Next <i class="bi bi-chevron-right"></i>
                        </span>
                    @else
                        <a class="page-link" href="{{ $products->nextPageUrl() }}">
                            Next <i class="bi bi-chevron-right"></i>
                        </a>
                    @endif
                </li>
            </ul>
        </nav>
    </div>

    <style>
        .product-card-small {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card-small:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .product-img-wrapper {
            position: relative;
            width: 100%;
            height: 180px;
            overflow: hidden;
            background: #f8f9fa;
        }
        
        .product-img-small {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-card-small:hover .product-img-small {
            transform: scale(1.05);
        }
        
        .product-category-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: #000000;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .product-body-small {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-name-small {
            color: var(--dark-color);
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 8px;
            line-height: 1.3;
            min-height: 2.6em;
        }
        
        .product-description-small {
            color: #000000;
            font-size: 0.8rem;
            margin-bottom: 10px;
            flex-grow: 1;
            line-height: 1.4;
            min-height: 2.8em;
        }
        
        .product-price-small {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 8px;
        }
        
        .product-stock-small {
            margin-bottom: 10px;
        }
        
        .product-stock-small .badge {
            font-size: 0.75rem;
            padding: 4px 8px;
        }
        
        .btn-primary-custom-small {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            color: #000000;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom-small:hover {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--dark-color) 100%);
            color: #000000;
            transform: translateY(-2px);
        }
        
        #searchInput, #categoryFilter, #sortSelect {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 15px;
        }
        
        #searchInput:focus, #categoryFilter:focus, #sortSelect:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(128, 0, 32, 0.1);
        }
        
        .product-card-item {
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Pagination Styling */
        .pagination {
            margin-top: 30px;
        }
        
        .page-link {
            background: white;
            border: 2px solid #e2e8f0;
            color: var(--dark-color);
            padding: 10px 20px;
            border-radius: 8px;
            margin: 0 5px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .page-link:hover {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: #000000;
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .page-item.disabled .page-link {
            opacity: 0.5;
            cursor: not-allowed;
            background: #f8f9fa;
            color: #6c757d;
        }
        
        .page-item.disabled .page-link:hover {
            transform: none;
            background: #f8f9fa;
            color: #6c757d;
            border-color: #e2e8f0;
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <script>
        $(document).ready(function() {
            const $container = $('#productsContainer');
            const $noResults = $('#noResults');
            const $items = $('.product-card-item');
            
            // Search functionality
            $('#searchInput').on('keyup', function() {
                filterProducts();
            });
            
            // Category filter
            $('#categoryFilter').on('change', function() {
                const category = $(this).val();
                if (category) {
                    const categoryUrl = "{{ url('/category') }}/" + encodeURIComponent(category);
                    window.location.href = categoryUrl;
                } else {
                    window.location.href = "{{ route('products.index') }}";
                }
            });
            
            // Sort functionality
            $('#sortSelect').on('change', function() {
                sortProducts();
            });
            
            function filterProducts() {
                const searchTerm = $('#searchInput').val().toLowerCase();
                let visibleCount = 0;
                
                $items.each(function() {
                    const $item = $(this);
                    const name = $item.data('name');
                    const category = $item.data('category');
                    const description = $item.data('description');
                    
                    const matches = name.includes(searchTerm) || 
                                  category.includes(searchTerm) || 
                                  description.includes(searchTerm);
                    
                    if (matches) {
                        $item.show();
                        visibleCount++;
                    } else {
                        $item.hide();
                    }
                });
                
                if (visibleCount === 0) {
                    $container.hide();
                    $noResults.show();
                } else {
                    $container.show();
                    $noResults.hide();
                }
            }
            
            function sortProducts() {
                const sortValue = $('#sortSelect').val();
                const [field, order] = sortValue.split('-');
                
                const sorted = $items.sort(function(a, b) {
                    let aVal, bVal;
                    
                    if (field === 'name') {
                        aVal = $(a).data('name');
                        bVal = $(b).data('name');
                    } else if (field === 'price') {
                        aVal = parseFloat($(a).data('price'));
                        bVal = parseFloat($(b).data('price'));
                    } else if (field === 'stock') {
                        aVal = parseInt($(a).data('stock'));
                        bVal = parseInt($(b).data('stock'));
                    }
                    
                    if (order === 'asc') {
                        return aVal > bVal ? 1 : -1;
                    } else {
                        return aVal < bVal ? 1 : -1;
                    }
                });
                
                $container.empty().append(sorted);
            }
        });
    </script>
@endsection
