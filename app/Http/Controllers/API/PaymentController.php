<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // 1. Get cart totals and net total for the frontend checkout page
    public function getPaymentDetails(Request $request)
    {
        $user = $request->user();
        $cartItems = $user->products;
        $shippingAmount = $cartItems->isEmpty() ? 0.00 : 20.00;

        $totalAmount = $cartItems->sum(function ($item) {
            return $item->price * $item->pivot->quantity;
        });

        $netTotal = $totalAmount + $shippingAmount;

        return response()->json([
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount,
            'shippingAmount' => $shippingAmount,
            'netTotal' => $netTotal
        ]);
    }

    // 2. Process Stripe Payment Intent & Save Order
    public function store(Request $request)
    {
        $user = $request->user();
        $cartItems = $user->products;

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 400);
        }

        $shippingAmount = 20.00;
        $totalAmount = $cartItems->sum(function ($item) {
            return $item->price * $item->pivot->quantity;
        });
        $netTotal = $totalAmount + $shippingAmount;

        $request->validate([
            'paymentMethod' => 'required|string',
        ]);

        try {
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

            $paymentIntent = $stripe->paymentIntents->create([
                'amount' => (int) round($netTotal * 100),
                'currency' => 'usd',
                'payment_method' => $request->paymentMethod,
                'confirm' => true,
                'automatic_payment_methods' => [
                    'enabled' => true,
                    'allow_redirects' => 'never',
                ],
            ]);

            // Save Order
            $order = Order::create([
                'buyer_id' => $user->id,
                'total_amount' => $netTotal,
                'shipping_amount' => $shippingAmount,
                'payment_status' => $paymentIntent->status,
            ]);

            // Save Order Items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->id,
                    'seller_id' => $cartItem->user_id ?? 1, // Fallback to ID 1 if product has no user_id
                    'quantity' => $cartItem->pivot->quantity,
                    'price_at_purchase' => $cartItem->price,
                ]);
            }

            // Clear Cart if successful
            if ($paymentIntent->status === 'succeeded') {
                $user->products()->detach();
            }

            return response()->json([
                'message' => 'Payment successful!',
                'order' => $order
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}