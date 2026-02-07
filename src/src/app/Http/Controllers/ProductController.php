<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $categories = Category::all();
    $query = Product::query();

    if ($request->filled('keyword')) {
        $query->where('name', 'like', '%' . $request->keyword . '%');
    }

    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

    switch($request->sort){
        case 'price_asc':
            $query->orderBy('price','asc');
            break;
        case 'price_desc':
            $query->orderBy('price','desc');
            break;
        default:
            $query->orderBy('created_at','desc');
            break;
    }

    $products = $query->paginate(10);

    $favoriteIds = Auth::check()
        ? Auth::user()->favorites()->pluck('products.id')->toArray()
        : [];

    return view('products.index', compact('products', 'categories','favoriteIds'));
}

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|integer',
        ]);

        Product::create([
            'name'           => $request->name,
            'price'          => $request->price,
            'category'       => $request->category,
            'stock_quantity' => $request->stock_quantity ?? 0,
            'image_path'     => $request->image_path,
            'gender'         => $request->gender ?? null,
        ]);

        return redirect()->route('products.index')
                         ->with('success', '商品を登録しました');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|integer',
        ]);

        $product->update($request->only([
            'name',
            'price',
            'category',
            'stock_quantity',
            'image_path',
            'gender',
        ]));

        return redirect()->route('products.show', $product)
                         ->with('success', '商品を更新しました');
    }
}
