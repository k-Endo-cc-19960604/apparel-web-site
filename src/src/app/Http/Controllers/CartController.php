<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Product $product)
    {
        $cart = session()->get('cart', []);

        // すでにカートにある場合
        if (isset($cart[$product->id])) {

            // 在庫上限チェック
            if ($cart[$product->id]['quantity'] >= $product->stock_quantity) {
                return back()->with('error', '在庫数を超えています');
            }

            $cart[$product->id]['quantity']++;

        } else {

            // 在庫0は追加不可
            if ($product->stock_quantity < 1) {
                return back()->with('error', '在庫がありません');
            }

            $cart[$product->id] = [
                'id'       => $product->id,
                'name'     => $product->name,
                'price'    => $product->price,
                'quantity' => 1,
                'image'    => $product->image_path,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'カートに追加しました');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0|max:' . $product->stock_quantity,
        ]);

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {

            // 数量0なら削除扱い
            if ($request->quantity == 0) {
                unset($cart[$product->id]);
                session()->put('cart', $cart);
                return redirect()->route('cart.index')->with('success', '商品を削除しました');
            }

            $cart[$product->id]['quantity'] = $request->quantity;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', '数量を更新しました');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', '商品を削除しました');
    }
}
