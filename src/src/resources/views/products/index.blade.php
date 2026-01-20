<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
</head>
<body>
    
<h1>商品一覧</h1>

{{-- 検索・カテゴリ --}}
<form method="GET" action="{{ route('products.index')}}">
    <div>
     <label>キーワード</label>
     <input type="text" name="keyword" value="{{request('keyword')}}" placeholder="商品名で検索">
    </div>

    <div>
     <label>カテゴリ</label>
     <select name="category">
        <option value="">選択してください</option>
        @foreach($categories as $category)
          <option value="{{$category->name}}" @selected(request('category')==$category->name)>
            {{$category->name}}
          </option> 
        @endforeach
      </select>
    </div>  

    <label>性別</label>
    <select name="gender">
     <option value="">選択してください</option>
     <option value="man" @selected(request('gender')=='man')>メンズ</option>
     <option value="woman" @selected(request('gender')=='woman')>レディース</option>
     <option value="kids" @selected(request('gender')=='kids')>キッズ</option>
    </select>

    <div>
      <button type="submit">検索</button>
    </div>
</form>

{{-- 商品一覧 --}}
 @if ($products->count())
  <ul>
     @foreach ($products as $product) 
     <li> 
        <p>商品名：{{ $product->name }}</p> 
        <p>価格：¥{{ number_format($product->price) }}</p>
         <img src="{{ asset($product->image_path ?? 'images/default.jpg') }}" alt="{{ $product->name }}" style="width:150px;height:auto;"> 
     </li> @endforeach 
   </ul>
  @else 
    <p>商品がありません</p>
  @endif


{{-- ページネーション --}}
<div>
   {{$products->withQueryString()->links()}}
</div>    

<button type="button" onclick="location.href='/'">トップに戻る</button>

</body>
</html> 