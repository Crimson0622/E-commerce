@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Breadcrumb -->
    <div class="flex items-center justify-between mb-8">

        <div class="text-sm text-gray-500">

            <a href="{{ route('home') }}" class="hover:text-[#4A7C2F]">
                Home
            </a>

            <span class="mx-2">/</span>

            <span class="font-semibold text-gray-700">
                Admin Dashboard
            </span>

            <span class="mx-2">/</span>

            <span class="font-semibold text-[#4A7C2F]">
                Real-Time Monitoring
            </span>

        </div>
</div>

<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800">
        Real-Time Monitoring
    </h1>

    <p class="text-gray-500 mt-2">
        Monitor orders, customers, products, inventory, and sales in real time.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow p-6">
        <p class="text-gray-500 text-sm">Total Customers</p>
        <h2 class="text-3xl font-bold text-[#4A7C2F]">
            {{ $customers }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <p class="text-gray-500 text-sm">Total Orders</p>
        <h2 class="text-3xl font-bold text-blue-600">
            {{ $orders }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <p class="text-gray-500 text-sm">Products</p>
        <h2 class="text-3xl font-bold text-orange-500">
            {{ $products }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <p class="text-gray-500 text-sm">Revenue</p>
        <h2 class="text-3xl font-bold text-green-600">
            ₱{{ number_format($sales,2) }}
        </h2>
    </div>

</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-yellow-100 rounded-xl p-6">
        <p class="text-gray-600">Pending Orders</p>
        <h2 class="text-4xl font-bold">
            {{ $pendingOrders }}
        </h2>
    </div>

    <div class="bg-green-100 rounded-xl p-6">
        <p class="text-gray-600">Completed Orders</p>
        <h2 class="text-4xl font-bold">
            {{ $completedOrders }}
        </h2>
    </div>

    <div class="bg-red-100 rounded-xl p-6">
        <p class="text-gray-600">Cancelled Orders</p>
        <h2 class="text-4xl font-bold">
            {{ $cancelledOrders }}
        </h2>
    </div>

</div>

<div class="bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-bold mb-5">
        Recent Orders
    </h2>

    <table class="w-full">

        <thead>

            <tr class="border-b">

                <th class="text-left py-3">Order #</th>
                <th class="text-left">Customer</th>
                <th class="text-left">Payment</th>
                <th class="text-left">Status</th>
                <th class="text-right">Total</th>

            </tr>

        </thead>

        <tbody>

@forelse($recentOrders as $order)

    <!-- row -->

@empty

<tr>
    <td colspan="5" class="text-center py-8 text-gray-500">
        No recent orders found.
    </td>
</tr>

@endforelse

            <tr class="border-b">

                <td class="py-4">
                    {{ $order->order_number }}
                </td>

                <td>
                    {{ $order->user->first_name }}
                    {{ $order->user->last_name }}
                </td>

                <td>
                    {{ ucfirst($order->payment_method) }}
                </td>

                <td>

                    @if($order->status=='pending')

                        <span class="text-yellow-600 font-semibold">
                            Pending
                        </span>

                    @elseif($order->status=='completed')

                        <span class="text-green-600 font-semibold">
                            Completed
                        </span>

                    @else

                        <span class="text-red-600 font-semibold">
                            Cancelled
                        </span>

                    @endif

                </td>

                <td class="text-right">
                    ₱{{ number_format($order->total,2) }}
                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

<div class="bg-white rounded-xl shadow p-6 mt-8">

    <h2 class="text-xl font-bold mb-5">

        Low Stock Products

    </h2>

    <table class="w-full">

        <thead>

            <tr class="border-b">

                <th class="text-left py-3">Product</th>
                <th class="text-left">Stock</th>

            </tr>

        </thead>

        <tbody>

@forelse($lowStockProducts as $product)

    <!-- row -->

@empty

<tr>
    <td colspan="2" class="text-center py-8 text-gray-500">
        No low stock products.
    </td>
</tr>

@endforelse

            <tr class="border-b">

                <td class="py-3">

                    {{ $product->name }}

                </td>

                <td class="text-red-600 font-bold">

                    {{ $product->stock }}

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

<script>
setInterval(function () {
    location.reload();
}, 10000);
</script>

</div>

@endsection