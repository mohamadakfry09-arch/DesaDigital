<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function readAll()
    {
        $user = Auth::user() ?? auth('pegawai')->user();
        
        if ($user) {
            $user->unreadNotifications->markAsRead();
        }

        return back()->with('success', 'Semua notifikasi ditandai sebagai dibaca.');
    }

    public function markAsRead($id)
    {
        $user = Auth::user() ?? auth('pegawai')->user();
        $notification = $user->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? '/');
    }
}
