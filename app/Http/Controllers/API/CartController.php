<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $cartItems = $user->products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image ? asset('storage/' . $product->image) : null,
                'quantity' => $product->pivot->quantity,
                'subtotal' => $product->price * $product->pivot->quantity,
            ];
        });

        $totalAmount = $cartItems->sum('subtotal');
        // $cartCount = $cartItems('quantity')->count();
        return response()->json([
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount,
            // 'cartCount' => $cartCount,
        ]);
    }


    public function store(Request $request, $productId)
    {
        $user = $request->user();

        // Check if product already exists in user's cart
        $cartItem = $user->products()->where('product_id', $productId)->first();

        if ($cartItem) {
            // Increment quantity if it exists
            $user->products()->updateExistingPivot($productId, [
                'quantity' => $cartItem->pivot->quantity + 1
            ]);
        } else {
            // Attach new product with quantity 1
            $user->products()->attach($productId, [
                'quantity' => 1,
                'userType' => $user->userType ?? 'buyer',
            ]);
        }

        return response()->json([
            'message' => 'Product added to cart successfully'
        ], 200);
    }
    public function increment(Request $request, $productId)
    {
        $user = $request->user();
        $product = $user->products()->where('product_id', $productId)->first();

        if ($product) {
            $user->products()->updateExistingPivot($productId, [
                'quantity' => $product->pivot->quantity + 1
            ]);
        }

        return response()->json(['message' => 'Quantity incremented']);
    }

    public function decrement(Request $request, $productId)
    {
        $user = $request->user();
        $product = $user->products()->where('product_id', $productId)->first();

        if ($product) {
            $quantity = $product->pivot->quantity;

            if ($quantity > 1) {
                $user->products()->updateExistingPivot($productId, [
                    'quantity' => $quantity - 1
                ]);
            } else {
                $user->products()->detach($productId);
            }
        }

        return response()->json(['message' => 'Quantity decremented']);
    }

    public function remove(Request $request, $productId)
    {
        $request->user()->products()->detach($productId);

        return response()->json(['message' => 'Item removed from cart']);
    }

    public function clear(Request $request)
    {
        $request->user()->products()->detach();

        return response()->json(['message' => 'Cart cleared']);
    }
}