<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem; 

class OrdersController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = $user->orders()->orderBy('created_at','asc')->get();

        return view('orders.index', compact('orders')); 
    }

    public function confirm(Request $request)
    {
        $cart = session('cart', []);
        $user = Auth::user();

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax = $subtotal * 0.1;
        $shipping = 500;
        $total = $subtotal + $tax + $shipping;

        return view('orders.confirm', compact(
            'cart',
            'user',
            'subtotal',
            'tax',
            'shipping',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required'
        ]);

        $cart = session('cart', []);
        $user = Auth::user();

        DB::transaction(function () use ($cart, $user, $request) {

            $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
            $tax = $subtotal * 0.1;
            $shipping = 500;
            $total = $subtotal + $tax + $shipping;

            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $total,
                'payment_method' => $request->payment_method,
                'status' => 0
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }
        });

        session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', '注文が完了しました！');
    }
}
