<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    
{{-- 検索・カテゴリ --}}
<form method="GET" action="{{ route('products.index')}}">
    <div>
      <br>
     <label>キーワード:</label>
     <input type="text" name="keyword" value="{{request('keyword')}}" placeholder="商品名で検索"
      class="w-50 border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
    </div>

    <div>
      <br>
     <label>カテゴリ:</label>
     <select name="category" class="w-50 border rounded px-3 py-2">
        <option value="">選択してください</option>
        @foreach($categories as $category)
          <option value="{{$category->name}}" @selected(request('category')==$category->name)>
            {{$category->name}}
          </option> 
        @endforeach
      </select>
    </div>  
    
    <div>
    <br>
    <label>性別:</label>
    <select name="gender" class="w-50 border rounded px-3 py-2">
     <option value="">選択してください</option>
     <option value="man" @selected(request('gender')=='man')>メンズ</option>
     <option value="woman" @selected(request('gender')=='woman')>レディース</option>
     <option value="kids" @selected(request('gender')=='kids')>キッズ</option>
    </select>
    </div> 

    <div>
      <br>
      <button type="submit"class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-30">検索</button>
    </div>
      <br>
</form>

{{-- 商品一覧 --}}
 @if ($products->count())
  <ul>
     @foreach ($products as $product) 
     <li> 
        <p>商品名：{{ $product->name }}</p> 
        <p>価格：¥{{ number_format($product->price) }}</p>
        <a href="{{ route('products.show', $product) }}">
         <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="w-40 h-40 object-cover rounded">
        </a>
     </li> @endforeach 
   </ul>
  @else 
    <p>商品がありません</p>
  @endif


{{-- ページネーション --}}
<div>
   {{$products->withQueryString()->links()}}
</div>    
<br>
<button type="button" onclick="location.href='/'"
 class="px-6 py-2 bg-gray-800 text-white rounded hover:bg-black transition">トップページへ戻る</button>

</body>
</html> 