<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    // パスワード変更画面の表示
    public function edit()
    {
        return view('password.edit');
    }

    // パスワード更新処理
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        // 現在のパスワードが正しいかチェック
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => '現在のパスワードが違います。',
            ]);
        }

        // 新しいパスワードへ更新
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()
            ->route('password.edit')
            ->with('success', 'パスワードを変更しました');
    }
}
