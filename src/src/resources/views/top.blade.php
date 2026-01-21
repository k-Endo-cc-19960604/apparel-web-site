<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>アパレルECサイト</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<!-- ================= ヘッダー ================= -->
<body class="bg-gray-100 font-sans">
    <header class="bg-white shadow p-4 flex justify-between items-center">
        <h3 class="text-2xl font-bold text-gray-800"><strong>E A S</strong></h3>
        <div>
             @guest
            <a href="{{ route('login') }}" class="bg-blue-500 text-white px-4 py-2 rounded mr-2 hover:bg-blue-600">ログイン</a>
            <a href="{{ route('register') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">新規登録</a>
             @endguest

            <div class="flex items-center space-x-4 ml-4">
            @auth
            <a href="{{ route('orders.index') }}" class="text-gray-700 underline">購入履歴</a>
            <a href="{{ route('profile.edit') }}" class="text-gray-700 underline">プロフィール</a>
            <a href="{{ route('password.edit') }}" class="text-gray-700 underline">パスワード変更</a>
            <a href="{{ route('notification.settings') }}" class="text-gray-700 underline">通知設定</a>

            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
             @csrf
            <button type="submit" class="bg-black text-white px-4 py-2 rounded">ログアウト</button>
            </form>
            @endauth
        </div>
    </header>

    <!-- ================= メイン ================= -->
    <main class="max-w-6xl mx-auto p-8 space-y-12"> 
          <!-- 検索バー -->
           <form action="{{ route('products.index') }}" method="GET">
           <input type="text" name="keyword" placeholder="商品名・カテゴリで検索" class="w-full border rounded px-4 py-3">
           </form>

          <!-- カテゴリ -->
    <section class="flex justify-center space-x-6">
        <a href="{{ route('products.index', ['gender' => 'mens']) }}"
           class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition">メンズ</a>
        <a href="{{ route('products.index', ['gender' => 'ladies']) }}"
           class="px-6 py-3 bg-red-600 text-white rounded hover:bg-red-700 transition">レディース</a>
        <a href="{{ route('products.index', ['gender' => 'kids']) }}"
           class="px-6 py-3 bg-yellow-400 text-black rounded hover:bg-yellow-500 transition">キッズ</a>
    </section>

        <h2 class="text-3xl font-semibold mb-4">Welcome to E A S</h2>
        <a href="{{ route('products.index') }}"class="text-gray-700 underline">▶ 商品一覧</a> 
                
        <p class="text-gray-700 mb-6">最新のファッションアイテムをチェックして、あなたにぴったりのスタイルを見つけましょう。</p>

       <!-- 商品一覧 -->
<div class="grid grid-cols-3 gap-6">
    @forelse($products as $product)
    <div class="bg-white p-4 rounded shadow">
        <a href="{{ route('products.show', $product) }}">
            <img src="{{ asset($product->image_path ?? 'images/default.jpg') }}" 
                 alt="{{ $product->name ?? '商品名なし' }}" 
                 class="mb-2 w-full h-48 object-cover">
        </a>
        <h3 class="font-bold text-lg">{{ $product->name ?? '商品名なし' }}</h3>
        <br>
        <!-- スライダー（簡易） -->
        <section>
            <a href="{{ route('products.index') }}" class="min-w-[400px]">
                <img src="/images/slider/Winter.Fashion.jpg" class="rounded h-56 w-full object-cover">
                 <p class="text-center font-bold mt-2">新着アイテム</p>
　　　　　　　</a>

            <a href="{{ route('products.index', ['type' => 'sale']) }}" class="min-w-[400px]">
                <img src="/images/slider/Sale.jpg" class="rounded h-56 w-full object-cover">
                <p class="text-center font-bold mt-2">セール開催中</p>
            </a>
        </section>    
    </div>

    @empty
        <p>商品が登録されていません。</p>
    @endforelse
</div>
    </main> 

   <!-- ================= フッター ================= -->
    <footer class="bg-gray-200 text-center p-4 mt-8">
        &copy;  E A S
    </footer>

</body>
</html>
