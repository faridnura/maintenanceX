<?php

namespace App\Notifications\Channels;

use App\Jobs\SendFcmPush;
use App\Models\FcmToken;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Channel notifikasi Laravel -> Firebase Cloud Messaging.
 *
 * Dipakai oleh notification apa pun yang mendefinisikan toFcm($notifiable): array
 * dengan kunci title, body, url, type. Penerima = $notifiable itu sendiri, jadi aturan
 * "siapa yang dapat notifikasi" (per user / per role) otomatis SAMA dengan notifikasi database.
 */
class FcmChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        try {
            if (! method_exists($notification, 'toFcm')) {
                return;
            }

            $userId = (int) $notifiable->getKey();

            // Hemat antrean: sebagian besar user belum mengaktifkan push.
            if ($userId <= 0 || ! FcmToken::where('user_id', $userId)->exists()) {
                return;
            }

            $payload = $notification->toFcm($notifiable);

            SendFcmPush::dispatch(
                $userId,
                (string) ($payload['title'] ?? 'Maintenance X'),
                (string) ($payload['body'] ?? ''),
                (string) ($payload['url'] ?? '/'),
                (string) ($payload['type'] ?? 'info'),
            );
        } catch (Throwable $e) {
            // Push adalah pelengkap; notifikasi database sudah tersimpan.
            Log::warning('FcmChannel gagal', ['error' => $e->getMessage()]);
        }
    }
}
