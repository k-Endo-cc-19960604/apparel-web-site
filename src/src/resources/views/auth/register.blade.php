<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>新規登録 - Apparel Web Site</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

    <div class="bg-white p-8 rounded shadow w-96">
        <h1 class="text-2xl font-bold mb-6 text-center">新規登録</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label class="block mb-2">名前</label>
            <input type="text" name="name" class="w-full border p-2 mb-4 rounded">

            <label class="block mb-2">メールアドレス</label>
            <input type="email" name="email" class="w-full border p-2 mb-4 rounded">

            <label class="block mb-2">パスワード</label>
            <input type="password" name="password" class="w-full border p-2 mb-4 rounded">

            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded hover:bg-green-600">
                登録
            </button>
        </form>

        <p class="mt-4 text-center text-gray-600">
            すでにアカウントをお持ちの方は
            <a href="{{ route('login') }}" class="text-blue-500 hover:underline">ログイン</a>
        </p>
    </div>

</body>
</html>
