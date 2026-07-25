@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-8 py-10">

    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-10">
        <a href="{{ url('/') }}" class="hover:text-[#4A7C2F]">Home</a>
        <span class="mx-2">/</span>

        <a href="{{ url('/account') }}" class="hover:text-[#4A7C2F]">Cart</a>
        <span class="mx-2">/</span>

        <a href="{{ url('/product') }}" class="hover:text-[#4A7C2F]">Checkout</a>
 
    </div>
    
    <form action="{{ route('checkout.store') }}" method="POST">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-24">

        <!-- Billing Form -->
        <div>

            <h1 class="text-4xl font-bold mb-10">
                Billing Details
            </h1>

                <div>

                    <label class="block text-sm text-gray-500 mb-2">
                        First Name
                    </label>


                    <input
                    type="text"
                    name="first_name"
                    value="{{ old('first_name', auth()->user()->first_name ?? '') }}"
                    class="w-full bg-gray-100 rounded px-4 py-3 outline-none focus:ring-2 focus:ring-[#4A7C2F]">

                </div>

                <div>

                    <label class="block text-sm text-gray-500 mb-2">
                        Last Name
                    </label>

                    <input
                    type="text"
                    name="last_name"
                    value="{{ old('last_name', auth()->user()->last_name ?? '') }}"
                    class="w-full bg-gray-100 rounded px-4 py-3 outline-none focus:ring-2 focus:ring-[#4A7C2F]">

                </div>

                <div>

                    <label class="block text-sm text-gray-500 mb-2">
                        Street Address
                    </label>

                    <input
                    type="text"
                    name="street_address"
                    value="{{ old('street_address', auth()->user()->street_address ?? '') }}"
                    class="w-full bg-gray-100 rounded px-4 py-3 outline-none focus:ring-2 focus:ring-[#4A7C2F]">

                </div>

                <div>

                    <label class="block text-sm text-gray-500 mb-2">
                        Apartment, Floor, etc. (optional)
                    </label>

                    <input
                    type="text"
                    name="apartment"
                    value="{{ old('apartment', auth()->user()->apartment ?? '') }}"
                    class="w-full bg-gray-100 rounded px-4 py-3 outline-none">

                </div>

                <div>

                    <label class="block text-sm text-gray-500 mb-2">
                        Town / City
                    </label>

                    <input
                    type="text"
                    name="town"
                    value="{{ old('town', auth()->user()->town ?? '') }}"
                    class="w-full bg-gray-100 rounded px-4 py-3 outline-none">

                </div>

                <div>

                    <label class="block text-sm text-gray-500 mb-2">
                        Phone Number
                    </label>

                    <input
                    type="tel"
                    name="phone"
                    value="{{ old('phone', auth()->user()->phone ?? '') }}"
                    class="w-full bg-gray-100 rounded px-4 py-3 outline-none">

                </div>

                <div>

                    <label class="block text-sm text-gray-500 mb-2">
                        Email Address
                    </label>

                    <input
                    type="email"
                    name="email"
                    value="{{ old('email', auth()->user()->email ?? '') }}"
                    class="w-full bg-gray-100 rounded px-4 py-3 outline-none">

                </div>

                <label class="flex items-center gap-3 mt-5">

                <input
                       type="checkbox"
                       name="save_information"
                       value="1"
                       class="accent-[#F59E0B]">

                    <span class="text-sm text-gray-600">
                        Save this information for faster check-out next time
                    </span>

                </label>


        </div>

        <!-- Order Summary -->
        <div>

            <div class="space-y-6">


                <!-- Product -->
@foreach($cartItems as $item)

<div class="flex justify-between items-center">

    <div class="flex items-center gap-4">

        <img src="{{ asset('storage/'.$item->product->image) }}">

        <span>{{ $item->product->name }}</span>

    </div>

    <span>
        ₱{{ number_format($item->product->price * $item->quantity,2) }}
    </span>

</div>

@endforeach


                <hr>

                <div class="flex justify-between">

                    <span>
                        Subtotal
                    </span>

                    <span>
                       ₱{{ number_format($subtotal,2) }}
                    </span>

                </div>

                <div class="flex justify-between">

                    <span>
                        Shipping
                    </span>

                    <span>
                    @if($shipping == 0)
                     Free
                     @else
                     ₱{{ number_format($shipping,2) }}
                    @endif
                    </span>

                </div>

                <hr>

                <div class="flex justify-between font-semibold text-lg">

                    <span>
                        Total
                    </span>

                    <span>
                    ₱{{ number_format($total,2) }}
                    </span>

                </div>

                <!-- Payment -->
                <div class="space-y-4 mt-8">

                    <label class="flex items-center justify-between">

                        <div class="flex items-center gap-3">

                     <input type="radio" name="payment_method" value="card" checked>

                            <span>
                                Card Payment
                            </span>

                        </div>

                        <span class="text-2xl">
                            💳
                        </span>

                    </label>
                     <label class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">

                     <input type="radio" name="payment_method" value="ewallet">

                        <span>
                            E-wallet
                        </span>

                          </div>

                          <span class="text-2xl">
                             📱
                        </span>

                    </label>

                    <label class="flex items-center gap-3">

 

                     <input type="radio" name="payment_method" value="cod">

                        <span>
                            Cash on Delivery
                        </span>

                    </label>

                    
                </div>

<button type="submit"
        class="mt-8 bg-orange-500 hover:bg-orange-600 text-white px-10 py-4 rounded transition">
    Place Order
</button>
                </form>
            </div>

        </div>

    </div>

</div>
<!-- Order Success Modal -->
<div
    id="orderModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl p-10 relative">

        <!-- Close Button -->
        <button
            onclick="closeOrderModal()"
            class="absolute top-5 right-5 text-2xl text-gray-400 hover:text-red-500">

            ✕

        </button>

        <div class="border border-gray-300 p-8 text-center">

            <h2 class="text-xl font-bold mb-6">
                ✔ Order Confirmed!
            </h2>

            <p class="font-semibold">
                Thank you for your purchase.
            </p>

            <p class="text-gray-600 mb-6">
                Your order has been successfully placed
                <br>
                and is now being processed.
            </p>

            <hr class="my-6">

            <div class="space-y-2">

                <p>
                   {{ $order->order_number }}
                </p>

                <p>
                    {{ $order->estimated_delivery }}
                </p>

                <p>
                    {{ ucfirst($order->payment_method) }}
                </p>

            </div>

            <hr class="my-6">

            <p class="text-gray-600">
                Thank you for choosing
                <strong>Ambatugrow.</strong>
            </p>

            <p class="text-gray-600 mb-8">
                We hope you enjoy your purchase!
            </p>

            <div class="flex justify-center gap-6">

                <a
                    href="{{ url('/customer-orders') }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded">

                    Track My Order

                </a>

                <a
                    href="{{ url('/') }}"
                    class="bg-[#4A7C2F] hover:bg-[#3b6227] text-white px-6 py-3 rounded">

                    Continue Shopping

                </a>

            </div>

        </div>

    </div>

</div>

<script>

function openOrderModal(){

    document
        .getElementById('orderModal')
        .classList.remove('hidden');

    document
        .getElementById('orderModal')
        .classList.add('flex');

}

function closeOrderModal(){

    document
        .getElementById('orderModal')
        .classList.remove('flex');

    document
        .getElementById('orderModal')
        .classList.add('hidden');

}

</script>
@endsection