<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function home()
    {
        $products = Product::with('user')->get();

        return view('home', compact('products'));
    }

    public function products()
    {
        $products = Product::with('user')->get();

        return view('products', compact('products'));
    }

    public function about()
    {
        return view('about');
    }

    public function cart()
    {
        $cartItems = auth()->user()->products;

        $totalAmount = $cartItems->sum(function ($product) {
            return $product->price * $product->pivot->quantity;
        });

        return view('cart', compact('cartItems', 'totalAmount'));
    }
}
