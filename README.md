# Maintenance X — Equipment Maintenance Management System

Aplikasi **Laravel + Blade + MySQL** untuk mengelola laporan kerusakan, inspeksi, persetujuan biaya, Work Order, Preventive Maintenance, downtime, sparepart, dan riwayat perawatan equipment.

## Role
SUPERADMIN, ADMIN, SUPERVISOR, MANAGER, ENGINEER (teknisi), dan OPERATOR (pelapor lapangan). Hak akses halaman diatur lewat *permission* per pengguna; aksi sensitif tambahan dibatasi per role di sisi server.

## Alur utama
Operator melapor → Admin review dan menugaskan teknisi → Teknisi inspeksi (penyebab, rekomendasi, estimasi biaya, sparepart) → Admin validasi biaya → Supervisor → Manager → Work Order → Teknisi mengerjakan dan menyelesaikan → status equipment, downtime, Preventive Maintenance, history, activity log, dan notifikasi diperbarui dalam satu transaksi.

- Work Order yang dibatalkan dapat diganti WO baru (hanya satu WO aktif per request); stok sparepart yang sudah terpakai dikembalikan otomatis dan tercatat.
- Stok sparepart diubah lewat pemakaian, restock, atau koreksi (alasan wajib, jejak audit di `sparepart_stock_adjustments`); stok tidak pernah negatif.
- Jalur request langsung (tanpa inspeksi) dapat dimatikan lewat `config/maintenance.php`.

## Instalasi
1. Pastikan PHP 8.3+ (diperlukan Maatwebsite Excel 4), Composer, dan MySQL terpasang.
2. `composer install`
3. Salin `.env.example` menjadi `.env`, lalu isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. **Gunakan user database khusus (bukan root) dan biarkan `APP_DEBUG=false` di server.**
4. `php artisan key:generate`
5. **Backup database terlebih dahulu**, lalu `php artisan migrate`
6. `php artisan db:seed` (hanya untuk lingkungan development; ganti password akun demo sebelum dipakai nyata)
7. `php artisan serve`, buka http://127.0.0.1:8000

Jadwal Preventive Maintenance berjalan lewat scheduler Laravel; di server jalankan `php artisan schedule:work` atau cron `* * * * * php artisan schedule:run`.

## Pengujian
`php artisan test` memakai SQLite in-memory (lihat `phpunit.xml`) sehingga data development tidak tersentuh. Suite mencakup alur Operator → Work Order, ekspor history, Preventive Maintenance, stok sparepart, dan otorisasi.

## Catatan
- Jika database lama sudah memiliki tabel yang sama, migration tidak menghapus data, tetapi tetap backup sebelum migrate.
- Migration `2026_09_07_095900_create_preventive_maintenances_table` sebenarnya menambah kolom `next_maintenance` (tidak dipakai) dan `2026_09_16_073730_*` kosong. Keduanya dibiarkan agar riwayat migrasi database yang sudah berjalan tetap konsisten.

## Pembaruan Equipment: Foto WebP, QR Popup, dan Dokumen PDF

Pembaruan ini menambahkan:

- Popup informasi peralatan dan QR Code saat kursor diarahkan ke nama/foto peralatan pada daftar Equipment.
- Foto profil peralatan. File JPG/PNG/WebP yang diunggah dikonversi dan disimpan sebagai WebP.
- Pengelolaan foto (upload/ganti/hapus) dari halaman detail peralatan.
- Export daftar Equipment ke PDF dengan mengikuti filter pencarian yang aktif.
- Upload, arsip, unduh, dan hapus dokumen PDF pada halaman detail peralatan.
- Fitur Equipment, QR Code detail, dan Preventive Maintenance yang sudah ada tetap dipertahankan.

### Langkah setelah pembaruan

1. Jalankan migration: `php artisan migrate`.
2. Buat symbolic link storage jika belum ada: `php artisan storage:link`.
3. Pastikan ekstensi PHP `fileinfo` dan salah satu dari `gd` (dengan dukungan `imagewebp`) atau `imagick` aktif untuk konversi foto WebP.
4. Login dengan akun Admin/Superadmin untuk mengelola foto dan dokumen. Pengguna dengan izin melihat Equipment tetap dapat melihat foto, QR, dan mengunduh dokumen.
5. Buka menu Equipment. Tombol **Export PDF** tersedia di bagian atas daftar; pengelolaan foto dan dokumen tersedia pada halaman detail masing-masing peralatan.

Dokumen PDF disimpan pada disk lokal privat aplikasi, sedangkan foto WebP disimpan pada disk `public`.
