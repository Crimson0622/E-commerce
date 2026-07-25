<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class RealtimeController extends Controller
{
    public function index()
    {
        // Dashboard Cards
        $customers = User::count();
        $products = Product::count();
        $orders = Order::count();
        $sales = Order::sum('total');

        // Order Status
        $pendingOrders = Order::where('status', 'pending')->count();

        $completedOrders = Order::where('status', 'completed')->count();

        $cancelledOrders = Order::where('status', 'cancelled')->count();

        // Recent Orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        // Low Stock Products
        $lowStockProducts = Product::where('stock', '<=', 10)
            ->orderBy('stock')
            ->get();

        return view('admins.realtime', compact(
            'customers',
            'products',
            'orders',
            'sales',
            'pendingOrders',
            'completedOrders',
            'cancelledOrders',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}
