<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ショッピングカート</title>
    <script src="https://cdn.tailwindcss.com"></script> 
</head>    
<body class="bg-gray-100">
    
<div class="max-w-5xl mx-auto p-6 bg-white mt-10 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">ショッピングカート</h1>

    @if(empty($cart))
      <p>カートに商品がありません</p>
      <a href="{{route('products.index')}}" class="text-blue-600 underline">商品一覧へ戻る</a>
    @else
      <table class="w-full border">
        <thead>
          <tr class="bg-gray-100"> 
            <th class="p-2">商品</th>
            <th class="p-2">単価</th>
            <th class="p-2">数量</th>
            <th class="p-2">小計</th>
            <th class="p-2">操作</th>
          </tr>
        </thead>
        <tbody>
          @foreach($cart as $item)
          <tr class="border-t text-center">
            <td class="p-2 flex items-center gap-3">
              <img src= "{{asset($item['image']) }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded">
               {{ $item['name'] }}
            </td> 
            <td class="p-2">¥{{number_format($item['price'])}}</td>
            <td class="p-2">
            <form method="POST" action="{{route('cart.update', $item['id']) }}" class="flex justify-center gap-2">
             @csrf
              <input type="number" name="quantity" value="{{$item['quantity']}}" min="1" class="w-16 border rounded text-center">
              <button class="px-2 bg-gray-200 rounded">更新</button>
            </form>  
            </td>
　　　　　　　<td class="p-2">
              ¥{{ number_format($item['price'] * $item['quantity']) }}
             </td>
　　　　　　　<td class="p-2">
    　　　　　　<form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                @csrf
                <button class="text-red-600">削除</button>
               </form>
            </td>   
           </tr>
           @endforeach
          </tbody>
       </table> 

       {{-- 合計金額 --}}
        <div class="mt-6 text-right">
          <p class="text-xl font-bold"> 合計：¥{{ number_format($total)}}</p>  
        </div>  
    {{-- ボタンエリア --}}
<div class="mt-6 flex justify-end gap-4">

    {{-- 商品一覧へ戻る --}}
    <form action="{{ route('products.index') }}" method="GET">
        <button type="submit"
            class="px-6 py-3 bg-gray-500 text-white rounded hover:bg-gray-600">
            商品一覧へ戻る
        </button>
    </form>

    {{-- 購入に進む --}}
    <form action="{{ route('order.confirm') }}" method="POST">
        @csrf
        <button type="submit"
            class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700">
            購入に進む
        </button>
    </form>
</div>
</div>
@endif
</body>
</html>               