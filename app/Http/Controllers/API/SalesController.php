<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    // 1. List all sales belonging to the logged-in seller via their products
    public function sales(Request $request)
    {
        $user = auth()->user();

        // Join/query through the product relationship
        $query = OrderItem::with(['product.user', 'user']);

        // Restrict sellers so they only see order items where the product belongs to them
        if ($user->userType !== 'admin') {
            $query->whereHas('product', function ($q) use ($user) {
                $q->where('user_name', $user->id); // Change 'user_name' to 'user_id' if your products table uses user_id
            });
        }

        $sales = $query->latest()->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'seller_name' => $item->product?->user?->name ?? 'Unknown Seller',
                'product_name' => $item->product?->name ?? 'Deleted Product',
                'order_id' => $item->order_id,
                'quantity' => $item->quantity,
                'price_at_purchase' => $item->price_at_purchase,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
        });

        return response()->json($sales);
    }

    // 2. Fetch items for a specific order belonging ONLY to the logged-in seller's products
    public function sold_items($orderId)
    {
        $user = auth()->user();

        $query = OrderItem::with(['product.user', 'user'])
            ->where('order_id', $orderId);

        if ($user->userType !== 'admin') {
            $query->whereHas('product', function ($q) use ($user) {
                $q->where('user_name', $user->id); // Match product owner
            });
        }

        $sold_items = $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'product_name' => $item->product?->name ?? 'Deleted Product',
                'buyer_name' => $item->order?->user?->name ?? 'Deleted Account',
                'quantity' => $item->quantity,
                'price_at_purchase' => $item->price_at_purchase,
                'created_at' => $item->created_at,
            ];
        });

        return response()->json($sold_items);
    }

    public function sellerProfile($name)
    {
        $name = User::where('userType', 'seller')->where('name', $name)->first();
        $productCount = Product::where('user_name', $name->id)->count();
        return response()->json([
            'name' => $name,
            'product_count' => $productCount
        ]);
    }
}