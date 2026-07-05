<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalRevenue' => Order::where('status', 'delivered')->sum('total_amount'),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'recentOrders' => Order::latest()->take(10)->get(),
        ]);
    }

    // User Management
    public function users()
    {
        return view('admin.users.index', ['users' => User::paginate(15)]);
    }

    public function editUser($id)
    {
        return view('admin.users.edit', ['user' => User::findOrFail($id)]);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($this->validateUser($request, $id));
        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }

    public function deleteUser($id)
    {
        User::destroy($id);
        return back()->with('success', 'User deleted successfully!');
    }

    // Product Management
    public function products()
    {
        return view('admin.products.index', ['products' => Product::paginate(15)]);
    }

    public function createProduct()
    {
        return view('admin.products.create', ['sellers' => $this->getSellers()]);
    }

    public function storeProduct(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['image'] = $this->storeImage($request, $data['image'] ?? null);
        Product::create($data);
        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    public function editProduct($id)
    {
        return view('admin.products.edit', [
            'product' => Product::findOrFail($id),
            'sellers' => $this->getSellers(),
        ]);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $this->validateProduct($request);
        if ($request->filled('image')) {
            $data['image'] = $request->image;
        } else {
            unset($data['image']);
        }
        $product->update($data);
        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct($id)
    {
        Product::destroy($id);
        return back()->with('success', 'Product deleted successfully!');
    }

    // Order Management
    public function orders()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::with('items.product', 'user')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate(['status' => 'required|in:pending,processing,shipped,delivered,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated!');
    }

    // Reports
    public function reports()
    {
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $ordersByStatus = Order::selectRaw('status, count(*) as count')->groupBy('status')->get();
        $topProducts = OrderItem::selectRaw('product_id, sum(quantity) as total_sold')
                                ->groupBy('product_id')
                                ->with('product')
                                ->orderBy('total_sold', 'DESC')
                                ->take(10)
                                ->get();

        return view('admin.reports', compact('totalRevenue', 'ordersByStatus', 'topProducts'));
    }

    /**
     * Validate user data
     */
    private function validateUser(Request $request, $id = null)
    {
        return $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'is_admin' => 'boolean',
            'is_seller' => 'boolean',
            'password' => $id ? 'nullable|min:8' : 'required|min:8|confirmed',
        ]);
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
            'seller_id' => 'required|exists:users,id',
            'image' => 'nullable|string|max:255'
        ]);
    }

    /**
     * Store image file
     */
    private function storeImage($request, $currentImage = null)
    {
        if ($request->filled('image')) {
            return $request->image;
        }
        return $currentImage;
    }

    /**
     * Get all sellers
     */
    private function getSellers()
    {
        return User::where('is_seller', true)->get();
    }
}
