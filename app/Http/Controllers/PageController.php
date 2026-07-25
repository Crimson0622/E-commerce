<?php

namespace App\Http\Controllers;

use App\Models\Cart;

class PageController extends Controller
{
    // ADMIN
    public function adminsDashboard()
    {
        return view('admins.dashboard');
    }

    public function adminsOrders()
    {
        return view('admins.orders');
    }

    public function adminsInventory()
    {
        return view('admins.inventory');
    }

    // CUSTOMER
    public function home()
    {
        return view('home');
    }

    public function cart()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $shipping = 0;

        return view('cart', compact(
            'cartItems',
            'subtotal',
            'shipping'
        ));
    }

    public function contact()
    {
        return view('contact');
    }

    public function about()
    {
        return view('about');
    }

    public function signup()
    {
        return view('signup');
    }

    public function login()
    {
        return view('login');
    }

    public function wishlist()
    {
        return view('wishlist');
    }

    public function profile()
    {
        return view('profile');
    }

    public function shop()
    {
        return view('shop');
    }

    public function products()
    {
        return view('products');
    }

    public function customerOrders()
    {
        return view('customer-orders');
    }
}
