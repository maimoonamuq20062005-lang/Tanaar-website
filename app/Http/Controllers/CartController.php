<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart;
        $items = $cart ? $cart->items()->with('product')->get() : [];
        $total = $cart ? $cart->getTotal() : 0;
        return view('cart.index', compact('items', 'total', 'cart'));
    }

    public function add(Request $request, $productId)
    {
        $cart = $this->getOrCreateCart();
        $quantity = $request->input('quantity', 1);
        
        $cartItem = CartItem::firstOrCreate(
            ['cart_id' => $cart->id, 'product_id' => $productId],
            ['quantity' => $quantity]
        );

        if ($cartItem->wasRecentlyCreated) {
            return back()->with('success', 'Product added to cart!');
        }
        
        $cartItem->increment('quantity', $quantity);
        return back()->with('success', 'Product quantity updated!');
    }

    public function update(Request $request, $itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);
        $cartItem->update(['quantity' => $request->input('quantity', 1)]);
        return back()->with('success', 'Cart updated!');
    }

    public function remove($itemId)
    {
        CartItem::destroy($itemId);
        return back()->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        $cart = auth()->user()->cart;
        if ($cart) {
            $cart->items()->delete();
        }
        return back()->with('success', 'Cart cleared!');
    }

    /**
     * Get or create user cart
     */
    private function getOrCreateCart()
    {
        $user = auth()->user();
        return $user->cart ?? Cart::create(['user_id' => $user->id]);
    }}