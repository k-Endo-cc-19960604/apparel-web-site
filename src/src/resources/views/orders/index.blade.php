<!DOCTYPE html>
<html lang="Ja">
<head>
    <meta charset="UTF-8">
    <title>注文履歴一覧</title>
</head>
<body>
<div class="p-4">
 　 <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
    　🎉 注文が完了しました！
    </div>
   <h2 class="text-xl font-bold mb-4">＜購入履歴＞</h2>
    @if($orders->isEmpty())
    <P>まだ注文はありません。</P>
    @else
      　<ul class="space-y-2">
            @foreach($orders as $order)
                <li class="p-2 bg-white rounded shadow">
                    <div>注文ID: {{ $order->id }}</div>
                    <div>注文日: {{ $order->created_at->format('Y-m-d H:i') }}</div>
                    <div>合計金額: ¥{{ number_format($order->total_price) }}</div>
                </li>
            @endforeach
        </ul>
    @endif
</div>
<button type="button" onclick="location.href='/'">トップページへ戻る</button>
</body>
</html>     
