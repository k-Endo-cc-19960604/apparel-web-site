<h1>プロフィール編集</h1>

@if(session('success'))
  <p>{{session('success')}}</p>
@endif

<form action="{{route('profile.update')}}"method="POST">
    @csrf
    @method('PUT')

    <div>
      <label>名前</label><br>
      <input type="text" name="name" value="{{old('name',$user->name)}}">
      @error('name')
       <p>{{$message}}</p>
      @enderror
    </div>

    <div>
       <label>メールアドレス</label><br>
       <input type="email" name="email" value="{{old('email',$user->email)}}">
       @error('email')
        <p>{{$message}}</p>
        @enderror
    </div>
        
    <div>
       <label>住所</label><br>
       <input type="text" name="address" value="{{old('address',$user->address)}}">
       @error('address')
       <p>{{$message}}</p>
       @enderror
    </div>   

    <div>
        <label>電話番号</label><br>
        <input type="text" name="phonenumber" value="{{old('phonenumber',$user->phonenumber)}}">
        @error('phonenumber')
        <p>{{$message}}</p>
        @enderror
    </div>
   
    <button type="submit">更新する</button> <button type="button" onclick="location.href='/'">戻る</button>
</form>    


