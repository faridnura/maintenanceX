<?php

/*
 * Pengaturan tambahan: zona waktu aplikasi.
 * Hanya kunci ini yang diatur; sisanya memakai bawaan Laravel.
 * Bisa diganti lewat .env: APP_TIMEZONE=Asia/Jakarta
 */
return [
    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
];
