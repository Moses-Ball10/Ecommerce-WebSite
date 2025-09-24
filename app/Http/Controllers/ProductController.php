<?php

namespace App\Http\Controllers;

use illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        
        $products = Product::all();
        return view('products', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'type'  => 'required|string|max:255',
        ]);

        Product::create($validated);

        return redirect()->back()->with('success', 'Product added successfully!');
    }
    public function destroy(Product $product)
{
    $product->delete();

    return redirect()->back()->with('success', 'Product deleted successfully!');
}
}
