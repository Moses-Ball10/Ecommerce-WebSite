<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrederController extends Controller
{
    public function index(){
        $orders = Order::with('user')->get();
        return view('orders', compact('orders'));

    }
}
