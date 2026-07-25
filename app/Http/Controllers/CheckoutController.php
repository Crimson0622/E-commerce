<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $shipping = $subtotal >= 1000 ? 0 : 100;

        $total = $subtotal + $shipping;

        return view('checkout', compact(
            'cartItems',
            'subtotal',
            'shipping',
            'total'
        ));
    }

    public function store(Request $request)
    {
        //
    }
}
