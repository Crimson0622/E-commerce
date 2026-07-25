@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-8">
        <a href="{{ url('/') }}" class="hover:text-[#4A7C2F]">Home</a>

        <span class="mx-2">/</span>

        <span class="font-semibold text-gray-700">
            Admin Dashboard
        </span>

        <span class="mx-2">/</span>

        <span class="font-semibold text-[#4A7C2F]">
                Orders
        </span>
    </div>

    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold">
                Order Management
            </h1>

            <p class="text-gray-500">
                Manage all customer orders.
            </p>
        </div>

        <button
            class="bg-[#F59E0B] hover:bg-orange-600 text-white px-6 py-3 rounded-lg">

            Export CSV

        </button>

    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Total Orders</p>
            <h2 class="text-4xl font-bold mt-2">
               {{ $totalOrders }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Pending</p>
            <h2 class="text-4xl font-bold text-yellow-500 mt-2">{{ $pendingOrders }}</h2>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Delivered</p>
            <h2 class="text-4xl font-bold text-green-600 mt-2">{{ $deliveredOrders }}</h2>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Cancelled</p>
            <h2 class="text-4xl font-bold text-red-500 mt-2">{{ $cancelledOrders }}</h2>
        </div>

    </div>

    <!-- Search & Filters -->
    <div class="flex flex-col lg:flex-row gap-4 justify-between mb-8">

<form method="GET" action="{{ route('admins.orders') }}" class="flex flex-col lg:flex-row gap-4 justify-between mb-8">

    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Search customer..."
        class="w-full lg:w-96 border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-[#4A7C2F]">

        <div class="flex gap-3 flex-wrap">

<select
    name="status"
    class="border rounded-lg px-4 py-3">

    <option value="">All Status</option>

    <option value="Pending">Pending</option>

    <option value="Processing">Processing</option>

    <option value="Shipped">Shipped</option>

    <option value="Delivered">Delivered</option>

    <option value="Cancelled">Cancelled</option>

</select>       

<select
name="payment"
class="border rounded-lg px-4 py-3">

    <option value="">All Payments</option>

    <option value="Cash">Cash</option>

    <option value="GCash">GCash</option>

    <option value="Card">Card</option>

</select>

<button
type="submit"
class="bg-[#F59E0B] hover:bg-orange-600 text-white px-6 rounded-lg">

Apply Filter

</button>

</form>

        </div>

    </div>

    <!-- Orders Table -->
    <div class="overflow-x-auto bg-white rounded-xl shadow">

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr class="text-left text-gray-600">

                    <th class="p-4">ID</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Address</th>
                    <th class="p-4">Time</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Payment</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Update</th>
                    <th class="p-4 text-center">Action</th>

                </tr>

            </thead>

<tbody>

@forelse($orders as $order)

<tr class="border-t hover:bg-gray-50">

    <td class="p-4">{{ $order->id }}</td>

    <td class="p-4">{{ $order->customer_name }}</td>

    <td class="p-4">{{ $order->address }}</td>

    <td class="p-4">
        {{ $order->created_at->format('h:i A') }}
    </td>

    <td class="p-4">
        ₱{{ number_format($order->total_price,2) }}
    </td>

    <td class="p-4">
        {{ $order->payment_method }}
    </td>

    <td class="p-4">
        {{ $order->created_at->format('m/d/Y') }}
    </td>

    <td class="p-4">

        @php
            $colors = [
                'Pending' => 'bg-yellow-100 text-yellow-700',
                'Processing' => 'bg-blue-100 text-blue-700',
                'Shipped' => 'bg-purple-100 text-purple-700',
                'Delivered' => 'bg-green-100 text-green-700',
                'Cancelled' => 'bg-red-100 text-red-700',
            ];
        @endphp

        <span class="px-3 py-1 rounded-full text-sm {{ $colors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
            {{ $order->status }}
        </span>

    </td>

    <td class="p-4">

        <form
            action="{{ route('admins.orders.update',$order->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <select
                name="status"
                onchange="this.form.submit()"
                class="border rounded px-2 py-1">

                @foreach(['Pending','Processing','Shipped','Delivered','Cancelled'] as $status)

                    <option
                        value="{{ $status }}"
                        {{ $order->status == $status ? 'selected' : '' }}>

                        {{ $status }}

                    </option>

                @endforeach

            </select>

        </form>

    </td>

    <td class="p-4">

        <div class="flex gap-2 justify-center">

            <a
                href="{{ route('admins.orders.show',$order->id) }}"
                class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600">

                View

            </a>

            <form
                action="{{ route('admins.orders.destroy',$order->id) }}"
                method="POST">

                @csrf
                @method('DELETE')

                <button
                    class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600">

                    Delete

                </button>

            </form>

        </div>

    </td>

</tr>

@empty

<tr>

<td colspan="10" class="text-center p-8">

No orders found.

</td>

</tr>

@endforelse

</tbody>

<div class="mt-6">
    {{ $orders->links() }}
</div>

        </table>

    </div>

</div>

@endsection