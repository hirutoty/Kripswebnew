<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = collect(session()->get('notifications', []))->sortByDesc('time');
        return view('notifications.index', compact('notifications'));
    }

    public function clear()
    {
        session()->forget('notifications');
        return redirect()->route('notifications.index')->with('success', 'Semua notifikasi telah dibersihkan.');
    }

    public function deleteSelected(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array'
        ]);

        $notifications = session()->get('notifications', []);
        $idsToDelete = $request->notification_ids;

        // Filter out the notifications to be deleted
        $filteredNotifications = collect($notifications)->reject(function ($notification, $key) use ($idsToDelete) {
            return in_array($key, $idsToDelete);
        })->values()->all();

        session()->put('notifications', $filteredNotifications);

        return redirect()->route('notifications.index')->with('success', 'Notifikasi yang dipilih telah dihapus.');
    }
}
