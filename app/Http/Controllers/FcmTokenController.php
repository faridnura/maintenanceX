<?php

namespace App\Http\Controllers;

use App\Models\FcmToken;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FcmTokenController extends Controller
{
    /**
     * Daftarkan / perbarui token FCM perangkat ini untuk user yang sedang login.
     *
     * Token dikunci oleh token_hash (unik). Jika perangkat yang sama dipakai akun lain,
     * token otomatis dipindahkan ke akun yang login sekarang (bukan diduplikasi), sehingga
     * satu browser/HP tidak pernah menerima notifikasi milik dua akun sekaligus.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token'       => ['required', 'string', 'max:4096'],
            'device_name' => ['nullable', 'string', 'max:1000'],
        ]);

        $tokenHash = hash('sha256', $validated['token']);

        FcmToken::updateOrCreate(
            ['token_hash' => $tokenHash],
            [
                'user_id'     => Auth::id(),
                'token'       => $validated['token'],
                'device_name' => Str::limit($validated['device_name'] ?? '', 250, '') ?: null,
            ]
        );

        // Diingat per sesi login: dipakai saat logout untuk melepas token perangkat ini.
        $request->session()->put('fcm_token_hash', $tokenHash);

        return response()->json([
            'success' => true,
            'message' => 'Perangkat berhasil didaftarkan untuk push notification.',
        ]);
    }

    /**
     * Lepas token perangkat ini (tombol "Nonaktifkan"). Hanya token milik user sendiri.
     */
    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['nullable', 'string', 'max:4096'],
        ]);

        $tokenHash = isset($validated['token'])
            ? hash('sha256', $validated['token'])
            : $request->session()->get('fcm_token_hash');

        if ($tokenHash) {
            FcmToken::where('user_id', Auth::id())
                ->where('token_hash', $tokenHash)
                ->delete();
        }

        $request->session()->forget('fcm_token_hash');

        return response()->json([
            'success' => true,
            'message' => 'Push notification dinonaktifkan di perangkat ini.',
        ]);
    }

    /**
     * Kirim notifikasi uji ke perangkat milik user yang sedang login (lewat jalur yang sama
     * dengan notifikasi sungguhan: database + FCM). Untuk memverifikasi setup di HP.
     */
    public function test(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (! $user->fcmTokens()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat ini belum terdaftar. Aktifkan push notification terlebih dahulu.',
            ], 422);
        }

        NotificationService::user(
            $user,
            'Tes Push Notification',
            'Jika Anda melihat pesan ini di perangkat, push notification Maintenance X sudah berfungsi.',
            'info',
            route('notifications.index')
        );

        return response()->json([
            'success' => true,
            'devices' => $user->fcmTokens()->count(),
            'message' => 'Notifikasi uji dikirim. Tutup/sembunyikan tab untuk menguji mode background.',
        ]);
    }
}
