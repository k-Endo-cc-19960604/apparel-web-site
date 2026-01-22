<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>パスワード変更</title>
</head>
<body>
    <h1>パスワード変更</h1>
    
    <form action="{{route('password.update')}}" method="POST">
        @csrf

        <div>
            <label>現在のパスワード：</label>
            <input type="password" name="current_password">
       </div>    

       <div>
         <label>新しいパスワード：</label>
         <input type="password" name="password_confirmation">
       </div>  

       <button type="submit">変更する</button> <button type="button" onclick="location.href='/'">戻る</button>
    </form>
</body>
</html>
