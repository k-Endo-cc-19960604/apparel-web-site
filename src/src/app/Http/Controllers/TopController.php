<?php

namespace App\Http\Controllers;

use App\Models\Product;

class TopController extends Controller
{
    public function index()
    {
        $products = Product::all(); 
        return view('top', compact('products'));
    }
}