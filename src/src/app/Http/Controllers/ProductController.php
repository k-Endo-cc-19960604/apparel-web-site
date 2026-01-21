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
     $categories=Category::all();

     // 商品一覧クエリ
     $query=Product::query();

     // キーワード検索
      if($request->filled('keyword')) {
       $query->where('name','like','%'.$request->keyword . '%');
       }

     // カテゴリ検索（string）
      if($request->filled('category')){
       $query->where('category',$request->category);
       }

      // カテゴリ検索（メンズ、レディース、キッズ）
      if($request->filled('gender')) {

          $genderMap = [
        'mens'   => 'mens',
        'ladies' => 'ladies',
        'kids'   => 'kids',
    ];

    if (isset($genderMap[$request->gender])) {
        $query->where(function ($q) use ($genderMap, $request) {
            $q->where('gender', $genderMap[$request->gender])
              ->orWhereNull('gender'); // 共通商品も表示
        });
    }
    }

      // ページネーション
      $products=$query->paginate(10);

   return view('products.index',compact('products','categories'));

    }

    public function show(Product $product)
{
    return view('products.show', compact('product'));
}
}
