<?php

namespace App\Notifications;

use App\Notifications\Channels\FcmChannel;
use App\Services\FirebasePushService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MaintenanceNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $type = 'info',
        public ?string $url = null,
    ) {}

    public function via(object $notifiable): array
    {
        // 'database' tetap yang utama (in-app, selalu tersimpan).
        // Push FCM hanya ditambahkan bila Admin SDK sudah terkonfigurasi.
        $channels = ['database'];

        if (FirebasePushService::isConfigured()) {
            $channels[] = FcmChannel::class;
        }

        return $channels;
    }

    /**
     * Payload untuk channel FCM (dibaca oleh FcmChannel).
     */
    public function toFcm(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body'  => $this->message,
            'url'   => $this->url ?? '/',
            'type'  => $this->type,
        ];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'type' => $this->type,
            'url' => $this->url,
        ];
    }
}