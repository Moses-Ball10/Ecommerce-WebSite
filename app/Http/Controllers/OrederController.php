<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrederController extends Controller
{
    public function index(){
        $orders = Order::with('user')->get();
        Order::where('is_read', false)->update(['is_read' => true]);
        return view('orders', compact('orders'));

    }
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:' . implode(',', Order::getStatuses()),
        ]);

        $order->update(['status' => $request->status]);
        Order::where('id', $order->id)->update(['is_status_changed' => true]);

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    public function destroy(Request $request, Order $order)
    {
        $order->delete();
        return redirect()->back()->with('success','Order has been deleted successfully.');
    }
   
}
