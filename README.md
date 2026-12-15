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
