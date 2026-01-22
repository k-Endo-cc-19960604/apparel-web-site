<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
   {
      $user=Auth::user();
      return view('auth.edit',compact('user'));
   }

   public function update(Request $request)
   {
    $user=Auth::user();

    $user->name=$request->name;
    $user->email=$request->email;
    $user->address=$request->address;
    $user->phonenumber=$request->phonenumber;

    $user->save();

    return redirect()->route('profile.edit')->with('success','プロフィールを更新しました。');

   }

}
