<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->latest('date_sent')
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(
        Request $request,
        Notification $notification
    ) {
        abort_unless(
            $notification->user_id === $request->user()->user_id,
            403
        );

        $notification->update([
            'read_status' => true,
        ]);

        return back()->with(
            'success',
            'Notification marked as read.'
        );
    }
}   