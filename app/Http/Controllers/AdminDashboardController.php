<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Dashboard Statistics
        $totalProducts = Product::count();

        $ordersToday = Order::whereDate('created_at', today())->count();

        $totalCustomers = User::count();

        $monthlyRevenue = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        // Recent Orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admins.dashboard', compact(
            'totalProducts',
            'ordersToday',
            'totalCustomers',
            'monthlyRevenue',
            'recentOrders'
        ));
    }
}
