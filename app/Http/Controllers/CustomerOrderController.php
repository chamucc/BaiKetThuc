<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                    ->with('items')
                    ->latest()
                    ->paginate(10);
        return view('customer.orders', compact('orders'));
    }

    public function show($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
                    ->where('user_id', Auth::id())
                    ->with('items.product')
                    ->firstOrFail();
        return view('customer.order-detail', compact('order'));
    }
}
