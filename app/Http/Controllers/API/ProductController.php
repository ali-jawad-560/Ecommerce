<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Gate;
use Illuminate\Http\Request;
use Storage;

class ProductController extends Controller
{
    public function products(Request $request)
    {
        $user = auth('sanctum')->user();

        $query = Product::with(['user']);

        if ($user && $user->userType === 'seller') {
            $query->where('user_name', $user->id);
        }

        $products = $query->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'seller_name' => $product->user?->name ?? 'Unknown Seller',
                'image' => $product->image, // Return raw path so frontend handles URL construction cleanly
                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at,
            ];
        });

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'sellerProduct' => 'required|string|max:255',
            'sellerProductPrice' => 'required|numeric|min:0',
            'sellerProductImage' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('sellerProductImage')) {
            $imagePath = $request->file('sellerProductImage')->store('products', 'public');
        }

        $product = Product::create([
            'user_id' => $request->user()->id,
            'user_name' => $request->user()->id, // Required by database table
            'name' => $request->sellerProduct,
            'price' => $request->sellerProductPrice,
            'image' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);
    }

    public function editSellerProduct($productId)
    {

        $user = auth()->user();
        $query = Product::where('id', $productId);

        if ($user->userType !== 'admin') {
            $query->where('user_name', $user->id);
        }

        $product = $query->firstOrFail();

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'image' => $product->image,
        ]);
    }

    public function updateSellerProduct(Request $request, $productId)
    {

        $user = auth()->user();
        $query = Product::where('id', $productId);

        if ($user->userType !== 'admin') {
            $query->where('user_name', $user->id);
        }

        $product = $query->firstOrFail();

        $request->validate([
            'sellerProduct' => 'required|string|max:255|unique:products,name,' . $product->id,
            'sellerProductPrice' => 'required|numeric|min:0.01',
            'sellerProductImage' => 'nullable|image|max:2048',
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('sellerProductImage')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $imagePath = $request->file('sellerProductImage')->store('products', 'public');
        }

        $product->update([
            'name' => $request->sellerProduct,
            'price' => $request->sellerProductPrice,
            'image' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ]);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'product not found'
            ], 404);
        }


        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }
}