<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Profile Dashboard
    public function index()
    {
        return view('profile.index');
    }

    // User Orders
    public function orders()
    {
        $orders = \Illuminate\Support\Facades\Auth::user()->orders()->latest()->get();
        return view('profile.orders.index', compact('orders'));
    }

    // Order Detail
    public function showOrder(\App\Models\Order $order)
    {
        // Security check: ensure order belongs to user
        if ($order->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }
        return view('profile.orders.show', compact('order'));
    }
}
