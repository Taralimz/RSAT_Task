<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function poll()
    {
        $user = auth()->user();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $user->unreadNotifications()
                ->latest()
                ->take(5)
                ->get()
                ->map(fn($n) => [
                    'id'      => $n->id,
                    'data'    => $n->data,
                    'created' => $n->created_at->diffForHumans(),
                ]),
        ]);
    }

    public function markRead(Request $request)
    {
        if ($request->input('id')) {
            auth()->user()->notifications()->where('id', $request->input('id'))->update(['read_at' => now()]);
        } else {
            auth()->user()->unreadNotifications->markAsRead();
        }

        return response()->json(['ok' => true]);
    }
}
