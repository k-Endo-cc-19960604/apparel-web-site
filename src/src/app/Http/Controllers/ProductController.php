<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // カテゴリ一覧（セレクトボックス用）
        $categories = Category::all();

        // 商品一覧クエリ
        $query = Product::query();

        // キーワード検索
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        // カテゴリ検索
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 性別検索
        if ($request->filled('gender')) {
            if ($request->gender === 'mens') {
                $query->where('gender', 'mens');
            } elseif ($request->gender === 'ladies') {
                $query->where('image_path', 'images/gender/ladies/woman_onepiece.jpg');
            } elseif ($request->gender === 'kids') {
                $query->where('image_path', 'images/gender/kids/kids_tshirt.jpg');
            }
        }

        // ソート
        switch($request->sort){
            case 'price_asc':
                $query->orderBy('price','asc');
                break;
            case  'price_desc':
                $query->orderBy('price','desc') ;
                break;
            case 'new':
            default:
            $query->orderBy('created_at','desc')  ;
            break;      
        }
      

        // ページネーション
        $products = $query->paginate(10);

        return view('products.index', compact('products', 'categories'));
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
