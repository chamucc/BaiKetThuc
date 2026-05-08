<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders   = Order::count();
        $totalRevenue  = Order::where('status', 'shipped')->sum('total');
        $totalProducts = Product::count();
        $totalUsers    = User::where('role', 0)->count();
        $recentOrders  = Order::with('user')->latest()->take(5)->get();
        $orderStats    = [
            'new'        => Order::where('status', 'new')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped'    => Order::where('status', 'shipped')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact(
            'totalOrders', 'totalRevenue', 'totalProducts',
            'totalUsers', 'recentOrders', 'orderStats'
        ));
    }
}
