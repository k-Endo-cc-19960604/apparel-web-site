<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }} - 商品詳細</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="max-w-4xl mx-auto p-8 bg-white shadow rounded mt-8">
    <h1 class="text-2xl font-bold mb-4">{{ $product->name }}</h1>

    <img src="{{ asset($product->image_path ?? 'images/default.jpg') }}" 
         alt="{{ $product->name }}" 
         class="mb-4 w-full h-96 object-cover rounded">
    
    <!-- 価格表示 -->
    @php
        $taxRate = 0.1; // 消費税10%
        $discount = $product->discount ?? 0; // 割引額 or 割引率があれば
        $priceBeforeDiscount = $product->price;
        $priceAfterDiscount = $priceBeforeDiscount - $discount;
        $priceInclTax = ceil($priceAfterDiscount * (1 + $taxRate));
    @endphp
    <p class="text-gray-700 mb-4">
        <strong>価格:</strong>
        <span class="text-red-600 font-bold">¥{{ number_format($priceAfterDiscount) }}</span>
        (税込: ¥{{ number_format($priceInclTax) }})
    </p>

    <!-- 商品説明（JSONをデコードして表示） -->
    @php
        $desc = json_decode($product->description, true) ?? [];
    @endphp
    <div class="mb-4">
        <h2 class="font-bold text-lg mb-2">商品説明</h2>
        <ul class="list-disc list-inside text-gray-700">
            <li><strong>素材:</strong> {{ $desc['素材'] ?? '商品のパッケージ裏に記載されております。' }}</li>
            <li><strong>使用例:</strong> {{ $desc['使用例'] ?? '商品のパッケージ裏に記載されております。' }}</li>
            <li><strong>洗濯方法:</strong> {{ $desc['洗濯方法'] ?? '商品のパッケージ裏に記載されております。' }}</li>
            <li><strong>オプション:</strong> {{ $desc['オプション'] ?? 'サイズ・カラー選択可' }}</li>
            <li><strong>在庫数:</strong> {{ $desc['在庫数'] ?? ($product->stock_quantity ?? '不明') }}</li>
            <li><strong>レビュー:</strong> {{ $desc['レビュー'] ?? '非常に着心地が良い。' }}</li>
        </ul>
    </div>

    <!-- オプション選択ボタン（例） -->
    <div class="mb-4">
        <h2 class="font-bold text-lg mb-2">オプション選択</h2>
        <span class="mr-2">サイズ:</span>
        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mr-2">S</button>
        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mr-2">M</button>
        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">L</button>
    </div>

    <!-- カラー選択 -->
    <div class="flex items-center gap-3 mb-4">
    <span>カラー:</span>
    <button class="px-4 py-2 bg-white text-black border rounded hover:ring hover:ring-gray-400">白</button>
    <button class="px-4 py-2 bg-black text-white rounded hover:ring hover:ring-gray-400">黒</button>
    <button class="px-4 py-2 bg-gray-400 text-black rounded hover:ring hover:ring-gray-500">グレー</button>
    <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">赤</button>
    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">青</button>
    </div>

    <br>
    <a href="{{ route('top') }}"class="inline-block bg-black text-white px-4 py-2 rounded hover:bg-gray-800">トップページへ戻る</a>
    <a href="#" class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">購入へ進む</a>
</div>
</body>
</html>
