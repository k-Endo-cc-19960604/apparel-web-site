<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\TopController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// トップページ（TopController を使用）
Route::get('/', [TopController::class, 'index'])->name('top');

// ログインページを表示
Route::get('/login', function () {
    return view('auth.login');  // Blade を返す
})->name('login');

// ログイン処理
Route::post('/login', function(Request $request) {
    $user = User::where('email', $request->email)->first();
    if($user && Hash::check($request->password, $user->password)){
        session(['user_id' => $user->id]);
        return redirect('/'); // トップページへ
    }
    return back()->withErrors(['email' => 'メールアドレスかパスワードが間違っています']);
});

// 登録ページを表示
Route::get('/register', function () {
    return view('auth.register');  // Blade を返す
})->name('register');

// 登録処理（簡易）
Route::post('/register', function(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    session(['user_id' => $user->id]);

    return redirect('/');
});
