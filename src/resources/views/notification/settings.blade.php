<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>通知設定</title>
</head>
<body>
    <h1>通知設定</h1>
    
    <form action="{{route('notification.update') }}" method="POST">
        @csrf

        <div>
           <label>
              <input type="checkbox" name="sms_notifications" value="1" {{ auth()->user()->sms_notifications ? 'checked' : '' }}>
              SMS通知を受け取る。
           </label>  
           <label>
              <input type="checkbox" name="email_notifications" value="1" {{ auth()->user()->email_notifications ? 'checked' : '' }}>
              email通知を受け取る。
           </label>  
        </div>  
        
        <button type="submit">保存</button>  <button type="button" onclick="location.href='/'">戻る</button>
</form>
</body>
</html>    