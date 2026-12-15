<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Cookie preferensi UI dibuat oleh JavaScript (tidak terenkripsi),
        // jadi dikecualikan dari EncryptCookies agar bisa dibaca di Blade.
        // Isinya hanya: accepted/rejected dan open/collapsed (bukan data sensitif).
        $middleware->encryptCookies(except: [
            'ksp_cookie_consent',
            'ksp_sidebar_state',
        ]);

        // Di belakang reverse proxy / Cloudflare / load balancer, percayai header X-Forwarded-*
        // agar Laravel tahu request aslinya HTTPS (URL, asset(), cookie secure).
        // Isi TRUSTED_PROXIES di .env: "*" atau daftar IP/CIDR dipisah koma. Kosong = tidak aktif.
        if ($trustedProxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(
                at: $trustedProxies === '*'
                    ? '*'
                    : array_map('trim', explode(',', $trustedProxies))
            );
        }

        // DAFTARKAN ALIAS PERMISSION DI SINI
        $middleware->alias([
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Logout dengan sesi/CSRF kedaluwarsa (error 419): sesi memang sudah tidak berlaku,
        // jadi cukup arahkan ke halaman login, bukan menampilkan "Page Expired".
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            if ($request->routeIs('logout')) {
                return redirect()->route('login');
            }

            // Login dengan halaman kedaluwarsa: tampilkan halaman login baru dengan pesan,
            // bukan layar "419 Page Expired".
            if ($request->routeIs('login.store')) {
                return redirect()
                    ->route('login')
                    ->withErrors(['login' => 'Halaman login sudah kedaluwarsa. Silakan masukkan username dan password sekali lagi.']);
            }
        });
    })->create();