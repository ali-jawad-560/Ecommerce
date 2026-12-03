<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $search = trim($request->input('search', ''));

        if ($search === '') {
            return response()->json([], 200);
        }

        $searchedProducts = Product::with('user')
            ->where('name', 'LIKE', "%{$search}%")
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'seller_name' => $product->user?->name ?? 'Unknown Seller',
                    'image' => $product->image,
                    'created_at' => $product->created_at,
                    'updated_at' => $product->updated_at,
                ];
            });

        return response()->json($searchedProducts, 200);
    }
}