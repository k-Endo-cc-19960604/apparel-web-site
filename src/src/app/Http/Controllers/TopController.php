<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class TopController extends Controller
{
    public function index()
    {
        $products = Product::all(); // すべての商品を取得
        $user=Auth::user();

        return view('top', compact('products','user'));
    }

}