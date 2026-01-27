<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>購入確認</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-8 mt-10">

    <h1 class="text-3xl font-bold mb-8 text-center">＜ご注文内容の確認＞</h1>

    {{-- 配送先情報 --}}
    <div class="mb-10">
        <h2 class="text-xl font-semibold border-b pb-2 mb-4">＜配送先情報＞</h2>
        <p class="mb-1"><span class="font-semibold">氏名：</span>{{ $user->name }}</p>
        <p class="mb-3"><span class="font-semibold">住所：</span>{{ $user->address ?? '未登録' }}</p>
        <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:underline text-sm">
            配送先情報を変更する
        </a>
    </div>

    {{-- 注文商品 --}}
    <div class="mb-10">
        <h2 class="text-xl font-semibold border-b pb-2 mb-4">＜注文商品＞</h2>
        <table class="w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">商品名</th>
                    <th class="p-2 border">数量</th>
                    <th class="p-2 border">価格</th>
                    <th class="p-2 border">小計</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cart as $item)
                <tr class="text-center">
                    <td class="p-2 border">{{ $item['name'] }}</td>
                    <td class="p-2 border">{{ $item['quantity'] }}</td>
                    <td class="p-2 border">¥{{ number_format($item['price']) }}</td>
                    <td class="p-2 border">¥{{ number_format($item['price'] * $item['quantity']) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- 支払い方法 --}}
    <div class="mb-10">
        <h2 class="text-xl font-semibold border-b pb-2 mb-4">＜支払い方法＞</h2>

        <form action="{{ route('order.store') }}" method="POST" class="space-y-4">
            @csrf

            @error('payment_method')
                <div class="text-red-600 text-sm">{{ $message }}</div>
            @enderror

            <label class="flex items-center gap-2">
                <input type="radio" name="payment_method" value="credit" required>
                クレジットカード
            </label>

            <label class="flex items-center gap-2">
                <input type="radio" name="payment_method" value="bank">
                銀行振込
            </label>

            <label class="flex items-center gap-2">
                <input type="radio" name="payment_method" value="cod">
                代金引換
            </label>

            {{-- 金額表示 --}}
            <div class="bg-gray-50 p-5 rounded mt-6 border">
                <h3 class="text-lg font-semibold mb-3">＜お支払い金額＞</h3>
                <p>商品合計：¥{{ number_format($subtotal) }}</p>
                <p>送料：¥{{ number_format($shipping) }}</p>
                <p>消費税：¥{{ number_format($tax) }}</p>
                <p class="text-xl font-bold mt-3">合計：¥{{ number_format($total) }}</p>
            </div>

            {{-- ボタンエリア --}}
            <div class="flex justify-between items-center mt-8">

                {{-- カートへ戻る --}}
                <a href="{{ route('cart.index') }}"
                   class="bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition">
                    カートへ戻る
                </a>

                {{-- 購入確定 --}}
                <button type="submit"
                    class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                    購入を確定する
                </button>

            </div>
        </form>
    </div>
</div>
</body>
</html>
