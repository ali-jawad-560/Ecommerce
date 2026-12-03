<?php

namespace App\Http\Controllers;

use App\Mail\welcomemail;
use App\Models\Order;
use App\Models\OrderItem;
use Gate;
use Illuminate\Http\Request;
use Mail;

class PaymentController extends Controller
{
    public function index()
    {
        Gate::authorize("isBuyer");

        $user = auth()->user();

        $cartItems = $user->products;
        $shippingAmount = 20.00;

        $totalAmount = $cartItems->sum(function ($item) {
            return $item->price * $item->pivot->quantity;
        });

        if ($cartItems->isEmpty()) {
            $shippingAmount = 0.00;
        }

        $netTotal = $totalAmount + $shippingAmount;

        return view('payment', compact(
            'cartItems',
            'totalAmount',
            'shippingAmount',
            'netTotal'
        ));
    }

    public function store(Request $request)
    {
        Gate::authorize("isBuyer");
        
        $user = auth()->user();

        $cartItems = $user->products;
        $shippingAmount = 20.00;

        $totalAmount = $cartItems->sum(function ($item) {
            return $item->price * $item->pivot->quantity;
        });

        if ($cartItems->isEmpty()) {
            $shippingAmount = 0.00;
        }

        $netTotal = $totalAmount + $shippingAmount;


        $request->validate([
            'paymentMethod' => 'required',
        ]);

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

        $order = Order::create([
            'buyer_id' => $user->id,
            'total_amount' => $netTotal,
            'shipping_amount' => $shippingAmount,
            'payment_status' => $paymentIntent->status,
        ]);

        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->id,
                'seller_id' => $cartItem->user_name,
                'quantity' => $cartItem->pivot->quantity,
                'price_at_purchase' => $cartItem->price,
            ]);
        }

        if ($paymentIntent->status === 'succeeded') {
            auth()->user()->products()->detach();
        }

        return redirect()->back()->with("success", "Payment successfull!");

    }

}
