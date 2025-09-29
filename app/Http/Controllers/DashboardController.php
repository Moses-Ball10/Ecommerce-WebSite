<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;


class DashboardController extends Controller
{
        public function index(Request $request)
    {

        $query = Product::query();

        if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter by category/type
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // Price range
    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }
    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    // Stock availability
    if ($request->stock === 'in') {
        $query->where('stock', '>', 0);
    } elseif ($request->stock === 'out') {
        $query->where('stock', '=', 0);
    }

    // Get filtered products
    $products = $query->paginate(9); // pagination instead of all
        return view('dashboard', compact('products'));
    }
}

