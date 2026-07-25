@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    {{-- Breadcrumb --}}
    <div class="text-sm text-gray-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-[#4A7C2F]">
            Home
        </a>

        <span class="mx-2">/</span>

        <span class="text-gray-800 font-semibold">
            Cart
        </span>
    </div>

    {{-- Cart Table --}}
    <div class="overflow-x-auto">

        <table class="w-full bg-white shadow rounded-lg overflow-hidden">

            <thead class="bg-gray-50">

                <tr class="text-left text-gray-600">

                    <th class="p-5 font-semibold">
                        Product
                    </th>

                    <th class="p-5 font-semibold">
                        Price
                    </th>

                    <th class="p-5 font-semibold">
                        Quantity
                    </th>

                    <th class="p-5 font-semibold">
                        Subtotal
                    </th>

                    <th class="p-5"></th>

                </tr>

            </thead>
<tbody>

@forelse($cartItems as $item)

<tr class="border-t">

    <td class="p-5">

        <div class="flex items-center gap-4">

        @if($item->product->image)
    <img
        src="{{ asset('storage/' . $item->product->image) }}"
        alt="{{ $item->product->name }}"
        class="w-20 h-20 object-cover rounded">
        @else
    <img
        src="{{ asset('images/no-image.png') }}"
        alt="No image available"
        class="w-20 h-20 object-cover rounded">
        @endif

            <div>

                <h3 class="font-semibold">
                    {{ $item->product->name }}
                </h3>

                <p class="text-sm text-gray-500">
                    {{ $item->product->description }}
                </p>

            </div>

        </div>

    </td>

    <td class="p-5">
        ₱{{ number_format($item->product->price,2) }}
    </td>

<td class="p-5">

    <form action="{{ route('cart.update', $item->id) }}" method="POST">

        @csrf
        @method('PUT')

        <input
            type="number"
            name="quantity"
            value="{{ $item->quantity }}"
            min="1"
            class="w-20 border rounded-lg p-2 text-center">

        <button
            type="submit"
            class="mt-2 bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded">

            Update

        </button>

    </form>

</td>

<td class="p-5 font-semibold">

    ₱{{ number_format($item->product->price * $item->quantity, 2) }}

</td>

<td class="p-5">

    <form action="{{ route('cart.remove', $item->id) }}" method="POST">

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

            Remove

        </button>

    </form>

</td>

</tr>

@empty

<tr>

    <td colspan="5" class="text-center py-8">

        Your cart is empty.

    </td>

</tr>

@endforelse
</tbody>
</table>

</div>

{{-- Action Buttons --}}
    {{-- Action Buttons --}}
    <div class="flex justify-between mt-8">

        <a
            href="{{ route('home') }}"
            class="border border-gray-300 px-6 py-3 rounded-lg hover:bg-gray-100 transition">

            Return To Shop

        </a>

    </div>
        {{-- Coupon & Cart Total --}}
       <div class="mt-12 flex justify-end">

        <!-- Cart Total -->
        <div class="w-full max-w-sm rounded-md border-2 border-gray-800 p-6">

            <h2 class="mb-5 text-xl font-semibold">
                Cart Total
            </h2>

            <div class="flex justify-between border-b py-3">
                <span>Subtotal</span>
                <span>₱{{ number_format($subtotal, 2) }}</span>
            </div>

            <div class="flex justify-between border-b py-3">
                <span>Shipping</span>
                <span>₱{{ number_format($shipping, 2) }}</span>
            </div>

            <div class="flex justify-between py-3 font-semibold">
                <span>Total</span>
                <span>₱{{ number_format($subtotal + $shipping,2) }}</span>
            </div>

            <div class="mt-6 text-center">

                <a
                    href="{{ route('checkout') }}"
                    class="inline-block rounded-md bg-[#F59E0B] px-8 py-3 font-medium text-white transition hover:bg-[#d97706]">

                    Proceed to Checkout

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
