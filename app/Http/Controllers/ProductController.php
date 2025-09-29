<?php

namespace App\Http\Controllers;

use illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;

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
            'image' => 'nullable|url',
        ]);
        

       


        Product::create([
            'name'  => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'type'  => $validated['type'],
            'image' => $validated['image'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    public function edit(Product $product)
{
    return view('product_edit', compact('product'));
}
public function update(Request $request, Product $product)
{
    $validated = $request->validate([
        'name'  => 'required|string|max:255',
        'price' => 'required|numeric|min:1',
        'stock' => 'required|integer|min:0',
        'type'  => 'required|string|max:255',
        'image' => 'nullable|url',
    ]);
    Product::where('id', $product->id)->update([
        'name'  => $validated['name'],
        'price' => $validated['price'],
        'stock' => $validated['stock'],
        'type'  => $validated['type'],
        'image' => $validated['image'] ?? null,
    ]);
    return redirect()->route('products.index')->with('success', 'Product updated successfully!');
}
    public function destroy(Product $product)
{
    $product->delete();

    return redirect()->back()->with('success', 'Product deleted successfully!');
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,csv,txt'
    ]);

    Excel::import(new ProductImport, $request->file('file'));

    return back()->with('success', 'Products imported successfully.');
}
}
