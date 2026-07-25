<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        // Search by customer name
        if ($request->filled('search')) {
            $query->where('customer_name', 'like', '%'.$request->search.'%');
        }

        // Filter by status
        if ($request->filled('status') && $request->status != 'All Status') {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment') && $request->payment != 'All Payments') {
            $query->where('payment_method', $request->payment);
        }

        // Get orders
        $orders = $query->latest()->paginate(10);

        // Dashboard statistics
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'Pending')->count();
        $deliveredOrders = Order::where('status', 'Delivered')->count();
        $cancelledOrders = Order::where('status', 'Cancelled')->count();

        return view('admins.orders', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'deliveredOrders',
            'cancelledOrders'
        ));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Pending,Processing,Shipped,Delivered,Cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->back()->with('success', 'Order deleted successfully.');
    }

    public function show(Order $order)
    {
        return view('admins.order-details', compact('order'));
    }
}
