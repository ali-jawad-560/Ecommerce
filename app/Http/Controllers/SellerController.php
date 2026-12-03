<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SellerController extends Controller
{

    public function addProduct()
    {
        return view("add-product");
    }
    public function addSellerProduct(Request $request, $name)
    {
        $request->validate([
            'sellerProduct' => 'required|unique:products,name',
            'sellerProductPrice' => 'required|numeric|min:0.01',
            'sellerProductImage' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('sellerProductImage')->store('products', 'public');

        Product::create([
            'name' => $request->sellerProduct,
            'price' => $request->sellerProductPrice,
            'image' => $imagePath,
            'user_name' => auth()->id()
        ]);

        return redirect()->back()
            ->with('success', 'Product added successfully');
    }

    public function removeSellerProduct($name, $productId)
    {
        $product = Product::where('id', $productId)
            ->where('user_name', auth()->id())
            ->firstOrFail();

        $product->delete();

        return redirect()->back()
            ->with('success', 'Product removed successfully');
    }

    public function editSellerProduct($name, $productId)
    {
        $product = Product::where('id', $productId)
            ->where('user_name', auth()->id())
            ->firstOrFail();

        return view('edit-product', compact('product'));
    }

    public function updateSellerProduct(Request $request, $name, $productId)
    {
        $product = Product::where('id', $productId)
            ->where('user_name', auth()->id())
            ->firstOrFail();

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

        return redirect('/seller/' . auth()->user()->name)
            ->with('success', 'Product updated successfully');
    }
}
