<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Add product to cart
    public function add($productId)
    {
        
        $product = Product::findOrFail($productId);

         if ($product->stock <= 0) {
        return redirect()->back()->with('error', 'Product is out of stock!');
    }
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $item = $cart->items()->where('product_id', $productId)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => 1,
                'price'      => $product->price,
            ]);
        }

        return back()->with('success', 'Added to cart');
    }

    // Show cart
    public function index()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
        return view('carts', compact('cart'));
    }

    // Checkout
    public function checkout()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        if (!$cart || $cart->items->isEmpty()) {
            return back()->with('error', 'Your cart is empty');
        }

        $order = \App\Models\Order::create([
            'user_id' => Auth::id(),
            'status' => 'pending',
            'total_amount' => $cart->items->sum(fn($i) => $i->price * $i->quantity),
            'item_count' => $cart->items->sum('quantity'),
            'shipping_address' => 'Algeria',
            "is_read" => false,
        ]);

        foreach ($cart->items as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->price,
            ]);

            $item->product->decrement('stock', $item->quantity);
        }

        $cart->delete();

        return redirect()->route('myorder.index')->with('success', 'Order placed successfully');
    }

}
