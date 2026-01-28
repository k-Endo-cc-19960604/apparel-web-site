<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

// Request
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

// Controllers
use App\Http\Controllers\TopController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// トップページ
Route::get('/', [TopController::class, 'index'])->name('top');

// ログインページ
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// ログイン処理
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// ログアウト処理
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// 登録ページ
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// 登録処理
Route::post('/register', function (RegisterRequest $request) {

    $user = User::create([
        'name'           => $request->name,
        'email'          => $request->email,
        'password_hash'  => Hash::make($request->password),
    ]);

    Auth::login($user);

    return redirect('/');
});

// プロフィール編集
Route::get('/profile/edit', [ProfileController::class, 'edit'])
    ->middleware('auth')
    ->name('profile.edit');

Route::put('/profile/update', [ProfileController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');


 // 注文履歴一覧
Route::get('/orders', [OrdersController::class, 'index'])
    ->middleware('auth')
    ->name('orders.index');


// パスワード変更
Route::get('/password/edit', [PasswordController::class, 'edit'])
    ->middleware('auth')
    ->name('password.edit');

Route::post('/password/update', [PasswordController::class, 'update'])
    ->middleware('auth')
    ->name('password.update');


// 通知設定
Route::get('/notification/settings', [NotificationController::class, 'settings'])
    ->middleware('auth')
    ->name('notification.settings');

Route::post('/notification/settings', [NotificationController::class, 'update'])
    ->middleware('auth')
    ->name('notification.update');


// 商品関連（一覧・詳細・登録・更新）
Route::resource('products', ProductController::class)
->only(['index','show']);


Route::get('/cart',[CartController::class,'index'])->name('cart.index');
Route::post('/cart/add/{product}',[CartController::class,'add'])->name('cart.add');
Route::post('/cart/update/{product}',[CartController::class,'update'])->name('cart.update');
Route::post('/cart/remove/{product}',[CartController::class,'remove'])->name('cart.remove');


// 注文確認画面
Route::post('/order/confirm',[OrdersController::class,'confirm'])
->middleware('auth')
->name('order.confirm');

// 注文確定処理
Route::post('/order/store',[OrdersController::class,'store'])
->middleware('auth')
->name('order.store');

// お気に入り登録処理
Route::post('/favorites/{product}', [FavoriteController::class, 'toggle'])
->middleware('auth')
->name('favorites.toggle');
  

