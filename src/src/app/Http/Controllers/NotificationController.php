<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function settings()
    {
        return view('notification.settings');
    }

    public function update(Request $request)
    {
        $user=Auth::user();

        $user->email_notifications = $request->has('email_notifications');
        $user->sms_notifications   = $request->has('sms_notifications');
        $user->save();

        return back()->with('success','通知を保存しました');
    }
}
