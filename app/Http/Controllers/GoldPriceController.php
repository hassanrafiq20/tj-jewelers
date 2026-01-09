<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GoldPriceController extends Controller
{
    public function index()
    {
        // In a real app, you might fetch live API rates here.
        // For now, we'll pass a base rate to the view.
        $baseRate24k = 240000; // Per 10g Gold in PKR
        $baseRateSilver = 3300; // Per 10g Silver in PKR
        return view('gold-price', compact('baseRate24k', 'baseRateSilver'));
    }
}
