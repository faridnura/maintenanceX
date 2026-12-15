<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Jika APP_URL memakai https:// (domain produksi atau tunnel Cloudflare/ngrok), semua URL yang
        // dibuat Laravel (asset(), route(), url(), action form) dipaksa https. Ini mencegah "Mixed Content"
        // di belakang reverse proxy, apa pun status pengaturan TRUSTED_PROXIES.
        // Dengan APP_URL http:// (localhost / IP LAN) tidak ada yang berubah.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
