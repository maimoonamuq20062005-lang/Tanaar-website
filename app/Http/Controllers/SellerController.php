<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();
        $sellerOrders = $this->getSellerOrders($userId);
        
        return view('seller.dashboard', [
            'products' => Product::where('seller_id', $userId)->count(),
            'orders' => $sellerOrders,
            'totalRevenue' => $this->calculateSellerRevenue($sellerOrders),
            'recentOrders' => $sellerOrders->sortByDesc('created_at')->take(5),
        ]);
    }

    public function products()
    {
        $products = Product::where('seller_id', auth()->id())->paginate(15);
        return view('seller.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('seller.products.create');
    }

    public function storeProduct(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['seller_id'] = auth()->id();
       
        Product::create($data);
        return redirect()->route('seller.products')->with('success', 'Product created successfully!');
    }

    public function editProduct($id)
    {
        return view('seller.products.edit', [
            'product' => $this->getSellerProduct($id)
        ]);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = $this->getSellerProduct($id);
        $data = $this->validateProduct($request);
        
        if ($request->filled('image')) {
            $data['image'] = $request->image;
        } else {
            unset($data['image']);
        }

        $product->update($data);
        return redirect()->route('seller.products')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct($id)
    {
        $this->getSellerProduct($id)->delete();
        return back()->with('success', 'Product deleted successfully!');
    }

    public function orders()
    {
        return view('seller.orders.index', [
            'orders' => $this->getSellerOrdersForPagination()
        ]);
    }

    public function showOrder($id)
    {
        $order = Order::with('items.product', 'user')->findOrFail($id);
        $this->authorizeSellerAccess($order);
        return view('seller.orders.show', ['order' => $order]);
    }

    /**
     * Validate product data
     */
    private function validateProduct(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255'
        ]);
    }

    /**
     * Get seller product by ID
     */
    private function getSellerProduct($id)
    {
        return Product::where('seller_id', auth()->id())->findOrFail($id);
    }

    /**
     * Get orders for seller
     */
    private function getSellerOrders($userId)
    {
        return OrderItem::whereIn('product_id', function($query) use ($userId) {
            $query->select('id')->from('products')->where('seller_id', $userId);
        })->with('order')->get();
    }

    /**
     * Get paginated seller orders
     */
    private function getSellerOrdersForPagination()
    {
        $userId = auth()->id();
        return Order::whereIn('id', function($query) use ($userId) {
            $query->select('order_id')->from('order_items')
                  ->whereIn('product_id', function($q) use ($userId) {
                      $q->select('id')->from('products')->where('seller_id', $userId);
                  });
        })->with('user', 'items')->latest()->paginate(15);
    }

    /**
     * Calculate seller total revenue
     */
    private function calculateSellerRevenue($orders)
    {
        return Order::whereIn('id', $orders->pluck('order_id'))
            ->where('status', 'delivered')
            ->sum('total_amount');
    }

    /**
     * Authorize seller access to order
     */
    private function authorizeSellerAccess($order)
    {
        $hasAccess = $order->items()->whereIn('product_id', function($query) {
            $query->select('id')->from('products')->where('seller_id', auth()->id());
        })->exists();

        if (!$hasAccess) {
            abort(403);
        }
    }}