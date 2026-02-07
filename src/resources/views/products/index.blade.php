<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

@php
    $cartCount = count(session('cart', []));
@endphp

<div class="flex justify-end mb-4">
    <a href="{{ route('cart.index') }}"
       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
        🛒 カートを見る（{{ $cartCount }}）
    </a>
</div>

    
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
    <select name="gender" class="w-50 border rounded px-3 py-2">
     <option value="">選択してください</option>
     <option value="mens" @selected(request('gender')=='mens')>メンズ</option>
     <option value="ladies" @selected(request('gender')=='ladies')>レディース</option>
     <option value="kids" @selected(request('gender')=='kids')>キッズ</option>
    </select>
    </div> 

    <div>
      <br>
      <label>並び替え:</label>
      <select name="sort" class="w-50 border rounded px-3 py-2">
        <option value="new" @selected(request('sort')=='new')>新着順</option>
        <option value="price_asc" @selected(request('sort')=='price_asc')>価格の安い順</option>
        <option value="price_desc" @selected(request('sort')=='price_desc')>価格の高い順</option>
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
  <div class="grid grid-cols-6 gap-4">
     @foreach ($products as $product) 
     <div class="p-4 bg-white rounded shadow flex flex-col items-center">
        <a href="{{ route('products.show', $product) }}">
          <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="w-40 h-40 object-cover rounded mb-2">
        </a>
        <p class="font-semibold text-center">{{ $product->name }}</p>
        <p class="text-gray-700 text-center">¥{{ number_format($product->price) }}</p>

        {{-- 在庫状況 --}}
        @if ($product->stock_quantity > 0)
            <p class="text-green-600 text-center">在庫あり：{{ $product->stock_quantity }} 個</p>
        @else
            <p class="text-gray-500 text-center">在庫なし</p>
        @endif

        {{-- お気に入りボタン --}}
        @auth
        <button class="favorite-btn text-2xl mb-1" data-id="{{$product->id}}">
          @if(in_array($product->id,$favoriteIds))
             💛
          @else 
              ♡ 
          @endif
        </button>
        @endauth      
        {{-- カート追加ボタン --}}
        @if ($product->stock_quantity > 0)
        <form method="POST" action="{{route('cart.add',$product) }}" class="mt-2">
            @csrf
            <button type="submit" 
                    class="mt-2 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                カートに追加
            </button>
        </form>
        @else
            <button type="button" 
                    class="mt-2 px-4 py-2 bg-gray-400 text-white rounded cursor-not-allowed" disabled>
                カートに追加不可
            </button>
        @endif
     </div> 
     @endforeach 
  </div>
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

<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.favorite-btn');
    if (!btn) return; // ボタン以外クリックなら無視

    const productId = btn.dataset.id;
    const wasFavorite = btn.textContent.trim() === '💛';

    // 先に見た目変更（爆速）
    btn.textContent = wasFavorite ? '♡' : '💛';

    fetch(`/favorites/${productId}/toggle`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'added') {
            btn.textContent = '💛';
        } else if (data.status === 'removed') {
            btn.textContent = '♡';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // 失敗したら元に戻す
        btn.textContent = wasFavorite ? '💛' : '♡';
        alert('通信エラー');
    });
});
</script>


</body>
</html> 
