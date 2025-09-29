<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class UserOrderController extends Controller
{
    public function index()
{
    $orders = Auth::user()->orders()->with('items.product')->get();
    Order::where('is_status_changed', true)->update(['is_status_changed' => false]);
    return view('myorder', compact('orders'));
}

public function cancel(Order $order)
{
    // Allow cancel only if still pending
    if (strtolower($order->status) !== 'pending') {
        return redirect()->back()->with('error', 'Only pending orders can be cancelled.');
    }
    //  foreach ($order->OrderItems as $item) {
    //     // Increment stock back
    //     $item->product->increment('stock', $item->quantity);
    // }

    $order->status = 'cancelled';
    $order->save();

    return redirect()->back()->with('success', 'Order cancelled successfully.');
}
}
