<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $search = trim($request->input('search', ''));

        if ($search === '') {
            return view('search', [
                'searchedProducts' => collect(),
                'search' => $search,
                'error' => 'Please enter a product name.'
            ]);
        }

        $searchedProducts = Product::where('name', 'LIKE', "%{$search}%")
            ->get();

        if ($searchedProducts->isEmpty()) {
            return view('search', [
                'searchedProducts' => $searchedProducts,
                'search' => $search,
                'error' => 'Product not found'
            ]);

        } else {
            return view('search', compact('searchedProducts', 'search'));
        }

    }
}
