<?php

namespace App\Services;

use App\Models\FcmToken;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Throwable;

/**
 * Pengirim Web Push lewat Firebase Cloud Messaging (Admin SDK / HTTP v1).
 *
 * Desain:
 * - Pesan DATA-ONLY (tanpa blok "notification"). Notifikasi ditampilkan oleh service worker
 *   (public/firebase-messaging-sw.js) sehingga tidak ada notifikasi ganda dan klik selalu
 *   membuka URL yang benar. Cocok juga untuk iOS (PWA) yang mewajibkan setiap push tampil.
 * - Token yang sudah mati (NotFound / invalid) otomatis dihapus dari tabel fcm_tokens.
 * - Tidak pernah melempar exception ke pemanggil: kegagalan push hanya dicatat di log.
 */
class FirebasePushService
{
    public function __construct(
        private Messaging $messaging
    ) {}

    /**
     * Apakah push siap dipakai? (saklar aktif + file/JSON kredensial Admin SDK tersedia)
     * Dicek SEBELUM Messaging dibuat, supaya salah path kredensial tidak membuat request error.
     */
    public static function isConfigured(): bool
    {
        if (! config('firebase-web.push_enabled')) {
            return false;
        }

        $project = config('firebase.default', 'app');
        $credentials = config("firebase.projects.{$project}.credentials");

        if (! is_string($credentials) || trim($credentials) === '') {
            return false;
        }

        if (str_starts_with(ltrim($credentials), '{')) {
            return true; // JSON langsung (mis. dari secret manager)
        }

        $path = preg_match('~^(/|[A-Za-z]:[\\\\/])~', $credentials)
            ? $credentials
            : base_path($credentials); // sama dengan cara kreait/laravel-firebase me-resolve path relatif

        return is_file($path) && is_readable($path);
    }

    /**
     * Ubah URL absolut (mis. dari route()) menjadi path relatif (/path?query) agar
     * tetap benar di domain mana pun (localhost, IP LAN, domain produksi).
     */
    public static function relativeUrl(?string $url): string
    {
        if ($url === null || trim($url) === '') {
            return '/';
        }

        $parts = parse_url($url);
        if ($parts === false) {
            return '/';
        }

        $path = $parts['path'] ?? '/';
        if (! str_starts_with($path, '/')) {
            $path = '/' . $path;
        }
        if (isset($parts['query'])) {
            $path .= '?' . $parts['query'];
        }
        if (isset($parts['fragment'])) {
            $path .= '#' . $parts['fragment'];
        }

        return $path;
    }

    /**
     * Kirim push ke SEMUA perangkat milik satu user.
     *
     * @param  array<string, scalar|null>  $extra  data tambahan (mis. ['type' => 'danger'])
     * @return int jumlah perangkat yang berhasil dikirimi
     */
    public function sendToUser(
        User $user,
        string $title,
        string $body,
        string $url = '/',
        array $extra = []
    ): int {
        $tokens = $user->fcmTokens()->orderBy('id')->pluck('token')->all();

        if ($tokens === []) {
            return 0;
        }

        $data = array_map(
            static fn ($v) => (string) $v,
            array_filter(
                array_merge($extra, [
                    'title' => $title,
                    'body'  => $body,
                    'url'   => self::relativeUrl($url),
                ]),
                static fn ($v) => $v !== null
            )
        );

        $message = CloudMessage::new()
            ->withData($data)
            ->withWebPushConfig([
                'headers' => [
                    'Urgency' => 'high',   // tampil segera, termasuk saat HP dalam mode hemat daya
                    'TTL'     => '86400',  // buang jika perangkat offline > 24 jam
                ],
            ]);

        try {
            $report = $this->messaging->sendMulticast($message, $tokens);
        } catch (Throwable $e) {
            Log::warning('Firebase push gagal dikirim', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);

            return 0;
        }

        $this->pruneDeadTokens(
            array_merge($report->unknownTokens(), $report->invalidTokens())
        );

        if ($report->hasFailures()) {
            Log::info('Sebagian push Firebase gagal', [
                'user_id'  => $user->id,
                'failures' => $report->failures()->count(),
                'total'    => $report->count(),
            ]);
        }

        return count($report->validTokens());
    }

    /**
     * Hapus token yang sudah tidak valid di Firebase (browser di-reset / app di-uninstall).
     *
     * @param  array<int, string>  $tokens
     */
    private function pruneDeadTokens(array $tokens): void
    {
        $tokens = array_values(array_unique($tokens));

        if ($tokens === []) {
            return;
        }

        FcmToken::whereIn(
            'token_hash',
            array_map(static fn (string $t) => hash('sha256', $t), $tokens)
        )->delete();
    }
}
