# Paket perbaikan FCM + PWA + deployment — Maintenance X

Struktur folder = struktur project. Salin (timpa) ke root project Anda.

## Langkah wajib di mesin Anda
1. Salin isi paket ini ke root project (timpa file yang sama).
2. Edit `.env` Anda (jangan pakai .env dari paket):
   - `FIREBASE_CREDENTIALS=storage/app/firebase/maintenance-x-8a43d-firebase-adminsdk-fbsvc-<...>.json`
     (HAPUS duplikasi `storage/app/firebase/` yang sekarang ada dua kali)
   - Tambah `FIREBASE_VAPID_KEY=` (Firebase Console > Project settings > Cloud Messaging > Web Push certificates)
   - Tambah `FIREBASE_PUSH_ENABLED=true`, `FIREBASE_JS_SDK_VERSION=13.0.0`
3. `php artisan migrate` (hanya membuat tabel `jobs`/`failed_jobs` bila belum ada)
4. `php artisan config:clear && php artisan route:clear && php artisan view:clear`
5. `php artisan test --filter=FcmPushTest` lalu `php artisan test` (pastikan fitur lama tetap lulus)
6. WAJIB: ROTASI service account key & APP_KEY (file/ZIP sudah pernah dibagikan). Lihat laporan.
7. Server produksi wajib PHP >= 8.3 (kreait/firebase-php 8.6 & maatwebsite/excel 4 mensyaratkan).
   Opsional agar composer.json jujur: ubah "php": "^8.2" -> "^8.3" lalu `composer update --lock`.
