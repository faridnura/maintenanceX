<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class FirebaseWebController extends Controller
{
    /**
     * Konfigurasi Firebase untuk service worker, dibangkitkan dari .env.
     *
     * Service worker tidak bisa memakai Blade/env, dan harus statis. Karena itu logika SW ada di
     * public/firebase-messaging-sw.js (statis) dan konfigurasinya dimuat lewat importScripts()
     * dari endpoint ini. Dengan begitu development & produksi cukup beda di .env.
     *
     * Aman dipublikasikan: isinya konfigurasi WEB Firebase (bukan rahasia). Private key Admin SDK
     * TIDAK pernah ada di sini.
     */
    public function messagingConfig(): Response
    {
        $config = array_filter([
            'apiKey'            => config('firebase-web.api_key'),
            'authDomain'        => config('firebase-web.auth_domain'),
            'projectId'         => config('firebase-web.project_id'),
            'storageBucket'     => config('firebase-web.storage_bucket'),
            'messagingSenderId' => config('firebase-web.messaging_sender_id'),
            'appId'             => config('firebase-web.app_id'),
        ], static fn ($v) => filled($v));

        $js = 'self.FIREBASE_SDK_VERSION = ' . json_encode((string) config('firebase-web.sdk_version')) . ";\n"
            . 'self.FIREBASE_WEB_CONFIG = ' . json_encode($config, JSON_UNESCAPED_SLASHES) . ";\n";

        return response($js, 200, [
            'Content-Type'           => 'application/javascript; charset=utf-8',
            // Selalu cek ulang: perubahan .env harus langsung sampai ke service worker.
            'Cache-Control'          => 'no-cache, no-store, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
