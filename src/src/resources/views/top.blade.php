<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>アパレルECサイト</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <script src="https://cdn.tailwindcss.com"></script>
</head>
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

    <!-- メインコンテンツ -->
    <main class="max-w-6xl mx-auto p-8">   
        <h2 class="text-3xl font-semibold mb-4">Welcome to E A S</h2>
        <a href="{{ route('products.index') }}"class="text-gray-700 underline">▶ 商品一覧</a> 
                
        <p class="text-gray-700 mb-6"> 
        <br>                                               
            最新のファッションアイテムをチェックして、あなたにぴったりのスタイルを見つけましょう。
        </p>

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
        <p class="text-gray-600">¥{{ number_format($product->price ?? 0) }}</p>
    </div>
    @empty
        <p>商品が登録されていません。</p>
    @endforelse
</div>

</div>

    </main>

    <footer class="bg-gray-200 text-center p-4 mt-8">
        &copy; E A S
    </footer>

</body>
</html>
