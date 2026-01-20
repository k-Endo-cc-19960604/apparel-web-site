<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン - Apparel Web Site</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

    <div class="bg-white p-8 rounded shadow w-96">
        <h1 class="text-2xl font-bold mb-6 text-center">ログイン</h1>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <label class="block mb-2">メールアドレス</label>
            <input type="email" name="email" class="w-full border p-2 mb-4 rounded">

            <label class="block mb-2">パスワード</label>
            <input type="password" name="password" class="w-full border p-2 mb-4 rounded">

            <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
                ログイン
            </button>
        </form>
        <a href="{{ route('top') }}" class="w-full bg-blue-500 text-white p-2 mt-4 rounded block text-center hover:bg-blue-600">
    戻る
　　　　　</a>


        <p class="mt-4 text-center text-gray-600">
            アカウントをお持ちでない方は
            <a href="{{ route('register') }}" class="text-green-500 hover:underline">新規登録</a>
        </p>
    </div>

   

</body>
</html>
