<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Quantity Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $cart->quantity = $request->quantity;
        $cart->save();

        return redirect()->route('cart')
            ->with('success', 'Cart updated successfully.');
    }

    // Add to Cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ]);

        $cart->quantity = ($cart->quantity ?? 0) + $request->quantity;

        $cart->save();

        return redirect()->route('cart')
            ->with('success', 'Product added to cart.');
    }

    // Remove Item
    public function remove($id)
    {
        Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect()->route('cart')
            ->with('success', 'Item removed from cart.');
    }
}
