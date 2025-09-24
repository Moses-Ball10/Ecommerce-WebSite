<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrederController extends Controller
{
    public function index(){
        $orders = Order::all();
        return view("orders", compact('orders'));
    }
}
