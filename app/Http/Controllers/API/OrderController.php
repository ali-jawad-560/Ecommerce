<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Gate;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function orders()
    {

        Gate::authorize('isBuyer');

        $orders = Order::where('buyer_id', auth()->id())->get()->map(function ($order) {
            return [
                'id' => $order?->id ?? 'Deleted Order',
                'buyer_id' => $order->user?->name ?? 'Deleted User',
                'total_amount' => $order->total_amount,
                'shipping_amount' => $order->shipping_amount,
                'payment_status' => $order->payment_status,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
            ];
        });

        return response()->json($orders);
    }

    public function order_items($orderId)
    {
        $user = auth()->user();
        $query = Order::with('user');

        if ($user->userType !== 'admin') {
            $query->where('buyer_id', $user->id);
        }
        // Fetch order items using the OrderItem model with relationships loaded
        $order_items = OrderItem::with(['product', 'user'])->where('order_id', $orderId)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'seller_id' => $item->user?->name ?? 'Unknown Seller',
                'product_id' => $item->product?->name ?? 'Deleted Product',
                'order_id' => $item->order_id,
                'quantity' => $item->quantity,
                'price_at_purchase' => $item->price_at_purchase,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
        });

        return response()->json($order_items);
    }
}
