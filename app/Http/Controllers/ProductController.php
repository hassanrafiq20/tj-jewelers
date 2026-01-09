<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('shop.index', compact('products'));
    }

    public function bullion()
    {
        $products = Product::whereIn('category', ['Gold Bar', 'Silver Bar'])->latest()->get();
        return view('shop.bullion', compact('products'));
    }

    public function show(Product $product)
    {
        // Find related products
        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}
