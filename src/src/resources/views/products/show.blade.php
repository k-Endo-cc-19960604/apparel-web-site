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

    <p class="text-gray-700 mb-2"><strong>カテゴリ:</strong> {{ $product->category }}</p>
    <p class="text-gray-700 mb-4"><strong>価格:</strong> ¥{{ number_format($product->price) }}</p>
    <p class="text-gray-700 mb-4"><strong>商品説明:</strong> {{ $product->description ?? 'なし' }}</p>

    <button onclick="location.href='{{ route('products.index') }}'" 
            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        商品一覧に戻る
    </button>
</div>

</body>
</html>
