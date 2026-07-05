<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::orderBy('created_at', 'DESC')->paginate(12);
        
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $reviews = $product->reviews()->with('user')->get();
        return view('products.show', compact('product', 'reviews'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $products = Product::where('name', 'LIKE', "%{$query}%")
                           ->orWhere('description', 'LIKE', "%{$query}%")
                           ->orWhere('category', 'LIKE', "%{$query}%")
                           ->paginate(12);

        return view('products.index', [
            'products' => $products,
            'categories' => $this->getCategories()
        ]);
    }

    public function category(Request $request, $category)
    {
        $category = urldecode($category);
        $query = Product::where('category', $category);

        // Apply filters
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // Apply sorting
        $query = $this->applySorting($query, $request->input('sort_by', 'latest'));
        
        return view('products.index', [
            'products' => $query->paginate(12),
            'categories' => $this->getCategories(),
            'category' => $category
        ]);
    }

    public function storeReview(Request $request, $productId)
    {
        Review::create([
            'product_id' => $productId,
            'user_id' => auth()->id(),
            'rating' => $request->validate(['rating' => 'required|integer|min:1|max:5'])['rating'],
            'comment' => $request->validate(['comment' => 'required|string|max:1000'])['comment']
        ]);

        return back()->with('success', 'Review added successfully!');
    }

    /**
     * Get all product categories
     */
    private function getCategories()
    {
        return Product::select('category')->distinct()->pluck('category')->toArray();
    }

    /**
     * Apply sorting to query
     */
    private function applySorting($query, $sortBy)
    {
        return match($sortBy) {
            'price_low' => $query->orderBy('price', 'ASC'),
            'price_high' => $query->orderBy('price', 'DESC'),
            'oldest' => $query->orderBy('created_at', 'ASC'),
            default => $query->orderBy('created_at', 'DESC'),
        };
    }}