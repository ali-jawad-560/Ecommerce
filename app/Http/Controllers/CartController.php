<?php

namespace App\Http\Controllers;

class CartController extends Controller
{
    public function addToCart($productId)
    {
        if (auth()->user()->isBuyer()) {
            $user = auth()->user();

            $cartItem = $user->products()
                ->where('product_id', $productId)
                ->first();

            if ($cartItem) {

                $user->products()->updateExistingPivot($productId, [
                    'quantity' => $cartItem->pivot->quantity + 1
                ]);

            } else {

                $user->products()->attach($productId, [
                    'quantity' => 1,
                    'userType' => $user->userType
                ]);
            }

            return redirect()->back();
        }
        

    }


    public function quantityIncrement($productId)
    {
        $user = auth()->user();

        $product = $user->products()
            ->where('product_id', $productId)
            ->first();

        if ($product) {

            $user->products()->updateExistingPivot($productId, [
                'quantity' => $product->pivot->quantity + 1
            ]);
        }

        return redirect()->back();
    }


    public function quantityDecrement($productId)
    {
        $user = auth()->user();

        $product = $user->products()
            ->where('product_id', $productId)
            ->first();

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

        return redirect()->back();
    }


    public function removeFromCart($productId)
    {
        auth()->user()->products()->detach($productId);

        return redirect()->back();
    }


    public function clearCart()
    {
        auth()->user()->products()->detach();

        return redirect()->back();
    }
}
