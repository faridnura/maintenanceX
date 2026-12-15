<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Menampilkan semua notification user.
     */
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        return view(
            'notifications.index',
            compact('notifications')
        );
    }

    /**
     * Ringkasan ringan untuk polling badge/toast (hanya notifikasi milik user login).
     */
    public function summary(): JsonResponse
    {
        $user = auth()->user();

        $latest = $user->unreadNotifications()
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($n) => [
                'id'       => $n->id,
                'title'    => (string) data_get($n->data, 'title', 'Notifikasi'),
                'message'  => (string) data_get($n->data, 'message', ''),
                'type'     => (string) data_get($n->data, 'type', 'info'),
                'read_url' => route('notifications.read', $n->id, false),
            ])
            ->values();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'latest'       => $latest,
        ]);
    }

    /**
     * Tandai satu notification sebagai sudah dibaca.
     */
    public function read(
        Request $request,
        string $id
    ): RedirectResponse {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = data_get(
            $notification->data,
            'url'
        );

        if ($url) {
            return redirect()->to($url);
        }

        return back();
    }

    /**
     * Tandai semua notification sebagai sudah dibaca.
     */
    public function markAllRead(): RedirectResponse
    {
        auth()->user()
            ->unreadNotifications
            ->markAsRead();

        return back()->with(
            'success',
            'Semua notifikasi telah ditandai sebagai sudah dibaca.'
        );
    }
}