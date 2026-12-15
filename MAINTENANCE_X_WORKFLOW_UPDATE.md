# Maintenance X — Pembaruan Alur Operator hingga Work Order

## Perubahan yang ditambahkan

1. Role `OPERATOR` pada pengelolaan pengguna dan portal laporan.
2. Operator dapat membuat laporan kerusakan dan melihat status laporannya sendiri.
3. Admin dapat menugaskan Engineer/Technician untuk inspeksi.
4. Teknisi yang ditugaskan dapat mengirim temuan inspeksi, penyebab kerusakan, rekomendasi, estimasi jasa, biaya tambahan, dan daftar sparepart.
5. Admin dapat memeriksa serta memverifikasi harga sparepart atau meminta revisi teknisi.
6. Estimasi yang tervalidasi diteruskan ke approval Supervisor lalu Manager sesuai status approval yang sudah ada.
7. Work Order menyimpan estimasi biaya yang disetujui dan biaya aktual saat penyelesaian.
8. Notifikasi dan Activity Log ditambahkan pada tahapan utama.
9. Route maintenance, work-order, dan downtime yang secara historis berada di grup `tickets` diarahkan memeriksa permission `maintenance` agar hak akses sesuai modul.

## File utama yang berubah

- `app/Http/Controllers/MaintenanceRequestController.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/WorkOrderController.php`
- `app/Http/Controllers/UserController.php`
- `app/Http/Middleware/CheckPermission.php`
- `app/Models/MaintenanceRequest.php`
- `app/Models/MaintenanceRequestSparepartEstimate.php` (baru)
- `app/Models/WorkOrder.php`
- `app/Models/User.php`
- `app/Policies/MaintenanceRequestPolicy.php`
- `routes/web.php`
- `resources/views/maintenance/operator/` (baru)
- `resources/views/dashboard/operator.blade.php` (baru)
- `resources/views/maintenance/show.blade.php`
- `resources/views/maintenance/index.blade.php`
- `resources/views/work-orders/show.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/users/index.blade.php`

## Migration baru

- `2026_10_21_000001_add_operator_inspection_cost_workflow.php`
- `2026_10_21_000002_add_cost_tracking_to_work_orders.php`

Migration menambahkan kolom dan tabel secara aditif. Jangan menjalankan `migrate:fresh` pada database yang berisi data penting.

## Cara menerapkan

1. Cadangkan database dan source code proyek sebelum mengganti file.
2. Salin perubahan dari ZIP ke proyek lokal.
3. Periksa `.env` lokal; file rahasia tidak disertakan dalam ZIP.
4. Jalankan `php artisan migrate`.
5. Buka User Management dan buat akun dengan role `OPERATOR`.
6. Pastikan akun Admin, Supervisor, Manager, dan Engineer/Technician memiliki permission `maintenance` serta `dashboard` sesuai tanggung jawab. Operator mendapat akses portal laporan berdasarkan role.
7. Login sebagai Operator dan buat laporan uji.
8. Login sebagai Admin, buka Maintenance Request, lalu tugaskan teknisi.
9. Login sebagai teknisi yang ditugaskan, kirim hasil inspeksi dan estimasi.
10. Login sebagai Admin, validasi harga sparepart dan lanjutkan ke approval.
11. Uji approval Supervisor dan Manager, kemudian buat Work Order dari request yang sudah `APPROVED`.
12. Selesaikan Work Order dan isi biaya aktual bila tersedia.

## Validasi yang dilakukan

- Pemeriksaan sintaks PHP: 166 file PHP diperiksa tanpa kesalahan sintaks.
- Kompilasi template Blade: 69 file Blade berhasil dikompilasi tanpa kesalahan sintaks Blade.

Pengujian integrasi Laravel penuh belum dapat dijalankan di lingkungan pemeriksaan ini karena beberapa ekstensi PHP yang dibutuhkan Laravel tidak tersedia (`mbstring` dan `DOM`). Jalankan feature/integration test di lingkungan Laragon atau PHP lokal yang memiliki ekstensi Laravel lengkap sebelum digunakan di staging/production.

## Catatan implementasi

- Status lama seperti `PENDING_SUPERVISOR`, `PENDING_MANAGER`, `APPROVED`, dan `REJECTED` tetap dipertahankan.
- Laporan baru diarahkan ke `SUBMITTED` sehingga tidak melewati inspeksi dan validasi biaya.
- `engineer_id` adalah kolom lama yang wajib diisi; untuk laporan baru kolom ini sementara diisi pembuat laporan dan diperbarui saat Admin menugaskan teknisi. Identitas pelapor sebenarnya disimpan di `reported_by`.
- Estimasi biaya berbeda dari biaya aktual Work Order.
- Sebelum deployment, lakukan UAT untuk seluruh role, cek konfigurasi notifikasi, dan review keamanan upload jika nanti bukti foto ditambahkan.
