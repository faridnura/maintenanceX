<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\FirebasePushService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Mengirim satu push ke semua perangkat milik satu user.
 *
 * - QUEUE_CONNECTION=sync     : berjalan langsung (development).
 * - QUEUE_CONNECTION=database : berjalan di background lewat `php artisan queue:work` (produksi),
 *                               sehingga request pengguna tidak menunggu Google.
 *
 * Job TIDAK PERNAH melempar exception: kegagalan push tidak boleh menggagalkan alur utama
 * (mis. persetujuan laporan) maupun mengisi tabel failed_jobs dengan retry yang percuma.
 */
class SendFcmPush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 1;

    public function __construct(
        public int $userId,
        public string $title,
        public string $body,
        public string $url = '/',
        public string $type = 'info',
    ) {}

    public function handle(): void
    {
        try {
            if (! FirebasePushService::isConfigured()) {
                return;
            }

            $user = User::find($this->userId);

            if (! $user) {
                return;
            }

            app(FirebasePushService::class)->sendToUser(
                $user,
                $this->title,
                $this->body,
                $this->url,
                ['type' => $this->type]
            );
        } catch (Throwable $e) {
            Log::warning('SendFcmPush gagal', [
                'user_id' => $this->userId,
                'error'   => $e->getMessage(),
            ]);
        }
    }
}
