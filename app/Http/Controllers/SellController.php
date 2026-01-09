<?php

namespace App\Http\Controllers;

use App\Models\SellRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('sell.index', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'item_type' => 'required|string',
            'metal_type' => 'required|string',
            'weight_g' => 'required|numeric|min:0.01',
            'purity' => 'required|string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
        ]);

        SellRequest::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'item_type' => $request->item_type,
            'metal_type' => $request->metal_type,
            'weight_g' => $request->weight_g,
            'purity' => $request->purity,
            'description' => $request->description,
            'image_url' => $request->image_url,
        ]);

        return redirect()->route('sell.index')->with('success', 'Your request has been submitted successfully! We will contact you soon.');
    }
}
