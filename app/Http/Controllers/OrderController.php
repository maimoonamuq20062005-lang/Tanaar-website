<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->orderBy('created_at', 'DESC')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);
        $this->authorize('view', $order);
        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request)
    {
        $user = auth()->user();
        $cart = $user->cart;

        if (!$cart || $cart->items->isEmpty()) {
            return back()->with('error', 'Your cart is empty!');
        }

        $validated = $request->validate([
            'shipping_address' => 'required|string|max:500',
            'payment_method' => 'required|in:credit_card,debit_card,bank_transfer'
        ]);

        $order = $this->createOrder($user, $cart, $validated);
        $this->createOrderItems($order, $cart);
        $cart->items()->delete();
        
        $this->sendOrderConfirmation($order);

        return redirect()->route('payment.show', $order->id)
                        ->with('success', 'Order placed! Please complete payment!');
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update($request->validate(['status' => 'required|in:pending,processing,shipped,delivered,cancelled']));
        return back()->with('success', 'Order status updated!');
    }

    /**
     * Create a new order
     */
    private function createOrder($user, $cart, $validated)
    {
        return Order::create([
            'user_id' => $user->id,
            'total_amount' => $cart->getTotal(),
            'status' => 'pending',
            'shipping_address' => $validated['shipping_address'],
            'payment_method' => $validated['payment_method'],
        ]);
    }

    /**
     * Create order items from cart
     */
    private function createOrderItems($order, $cart)
    {
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }
    }

    /**
     * Send order confirmation email
     */
    private function sendOrderConfirmation($order)
    {
        try {
            Mail::to($order->user->email)->send(new OrderConfirmation($order));
        } catch (\Exception $e) {
            \Log::error('Order email failed: ' . $e->getMessage());
        }
    }}