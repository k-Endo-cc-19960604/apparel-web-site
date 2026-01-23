<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  

class OrdersController extends Controller
{
    public function index()
    {
         $user=Auth::user();

         $orders=$user->orders()->orderBy('created_at','asc')->get();


        return view('orders.index',compact('orders')); 
    }
}
