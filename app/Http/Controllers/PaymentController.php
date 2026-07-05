<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show($orderId)
    {
        $order = Order::findOrFail($orderId);
        $this->authorize('view', $order);
        return view('payment.show', compact('order'));
    }

    public function process(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $this->authorize('view', $order);

        $this->validatePayment($request);
        $order->update(['status' => 'processing']);
        $this->sendConfirmationEmail($order);

        return redirect()->route('orders.show', $order->id)
                       ->with('success', 'Payment processed successfully! Order is being prepared.');
    }

    public function cancel($orderId)
    {
        $order = Order::findOrFail($orderId);
        $this->authorize('view', $order);

        if (!in_array($order->status, ['pending', 'processing'])) {
            return back()->with('error', 'Cannot cancel this order.');
        }

        $order->update(['status' => 'cancelled']);
        return back()->with('success', 'Order cancelled successfully.');
    }

    /**
     * Validate payment information
     */
    private function validatePayment(Request $request)
    {
        return $request->validate([
            'card_number' => 'required|regex:/^\d{16}$/',
            'card_holder' => 'required|string|max:255',
            'expiry' => ['required', 'regex:#^(0[1-9]|1[0-2])/\d{2}$#'],
            'cvv' => 'required|regex:/^\d{3,4}$/'
        ]);
    }

    /**
     * Send payment confirmation email
     */
    private function sendConfirmationEmail($order)
    {
        try {
            \Mail::to($order->user->email)->send(new \App\Mail\OrderConfirmation($order));
        } catch (\Exception $e) {
            \Log::error('Payment confirmation email failed: ' . $e->getMessage());
        }
    }}