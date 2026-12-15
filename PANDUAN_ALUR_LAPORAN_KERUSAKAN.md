# Alur Laporan Kerusakan (Operator → Work Order) — Panduan & Hasil Audit

> **Status verifikasi:** kode ditulis dan ditinjau secara statis, tetapi **belum dijalankan**.
> Sandbox tempat perubahan dibuat tidak memiliki PHP dan tidak punya akses jaringan, jadi
> `php artisan migrate` dan `php artisan test` **belum pernah dieksekusi**. Jalankan keduanya
> (langkah di bawah) sebelum memakai hasil ini, dan laporkan error yang muncul.

## 1. Kondisi awal (hasil audit)
- Laravel 12, Blade + Tailwind CDN, role disimpan di `users.role` (string), izin modul di `users.permissions` (JSON) + middleware `permission:*`.
- Alur lama: `Engineer/Admin → PENDING_SUPERVISOR → PENDING_MANAGER → APPROVED → Work Order` (policy + row lock). Tidak ada inspeksi, validasi biaya, maupun role Operator.
- `maintenance_requests.engineer_id` = pemohon (NOT NULL). Work Order sudah punya nomor otomatis `WO-YYYYMMDD-0001` dan unique `maintenance_request_id`.
- Status Maintenance Request **tidak pernah** berubah ke IN_PROGRESS/COMPLETED di kode lama (hanya Work Order yang berubah).

## 2. Masalah yang ditemukan
| # | Temuan | Tindakan |
|---|--------|----------|
| 1 | **Keamanan:** `/register` publik menerima `role` dan `permissions` dari input → siapa pun bisa membuat akun SUPERADMIN. | Diperbaiki: registrasi publik selalu `OPERATOR` + izin `dashboard, reports`. |
| 2 | Alur lama membolehkan request langsung ke approval tanpa inspeksi/validasi biaya. | Dipertahankan demi kompatibilitas, dapat dimatikan: `MAINTENANCE_ALLOW_DIRECT_REQUEST=false`. **Perlu keputusan mentor.** |
| 3 | Status request tidak sinkron dengan Work Order. | Request kini `IN_PROGRESS` saat WO mulai dan `COMPLETED` saat WO selesai. |
| 4 | Tidak ada pemisahan biaya estimasi vs aktual. | Kolom baru di `work_orders` + inspeksi. |
| 5 | File duplikat `*-DESKTOP-051R0P1.php`, folder `ksp/ksp`, `.env` ikut di repo/ZIP. | **Tidak diubah** (di luar lingkup); sebaiknya dibersihkan dan `.env` tidak di-commit. |
| 6 | `.env` berisi kredensial DB. | Rotasi password jika ZIP pernah dibagikan. |

## 3. Alur sebelum & sesudah
```
SEBELUM  Engineer ─► Supervisor ─► Manager ─► Work Order ─► Selesai

SESUDAH  Operator ─► Admin review ─► Teknisi inspeksi ─► Admin validasi biaya
                         │  ▲                │  ▲              │
                         ▼  │ (minta info)   ▼  │ (revisi)     ▼
                       Operator          Teknisi ◄───────── Supervisor ─► Manager ─► Work Order ─► Selesai
         (alur lama "request langsung" tetap ada selama config mengizinkan)
```

## 4. Pemetaan status (kompatibel)
Status lama dipertahankan. Status baru (kolom `status` string(30), tanpa perubahan skema):
`PENDING_ADMIN_REVIEW → INFO_REQUIRED ⇄ PENDING_ADMIN_REVIEW → PENDING_TECHNICIAN_INSPECTION → INSPECTION_IN_PROGRESS → PENDING_COST_VALIDATION ⇄ COST_REVISION_REQUIRED → PENDING_SUPERVISOR → PENDING_MANAGER → APPROVED → IN_PROGRESS → COMPLETED`; `REJECTED` dari review Admin / Supervisor / Manager; `REJECTED → COST_REVISION_REQUIRED` untuk pengajuan ulang.
`SUBMITTED` dari rancangan tidak dijadikan status tersendiri (event `submitted` di riwayat). Peta transisi tunggal: `App\Services\MaintenanceWorkflow::TRANSITIONS`.

## 5. File baru / diubah
**Baru:** migration `2026_10_21_000001/2` · `config/maintenance.php` · `app/Support/Money.php` · `app/Services/{MaintenanceWorkflow,AttachmentService}.php` · `app/Exceptions/InvalidWorkflowTransition.php` · model `MaintenanceInspection, …Item, MaintenanceAttachment, MaintenanceCostAudit, MaintenanceStatusHistory` · controller `OperatorReport, ReportReview, Inspection, CostValidation, MaintenanceAttachment` · view `reports/*, report-queue/*, inspections/*, cost-validation/*, dashboard/operator, partials/{mr-badge,report-timeline,report-attachments,report-flow,inspection-summary}` · `tests/Feature/OperatorReportWorkflowTest.php`.
**Diubah:** `routes/web.php` · `MaintenanceRequestPolicy` (abilitas baru + pemisahan tugas) · `MaintenanceRequest`, `WorkOrder` model · `MaintenanceRequestController` (guard validasi biaya, riwayat, notifikasi) · `WorkOrderController` (bawa estimasi disetujui, biaya aktual, sinkron status) · `AuthController`, `UserController`, `DashboardController` · `layouts/app` (menu) · `users/index`, `auth/register`, `maintenance/show`, `work-orders/show` · `DatabaseSeeder` (akun `operator`).

## 6. Role, izin, route
- Role baru `OPERATOR`; izin baru `reports` (ditambahkan ke User Management). Teknisi = role `ENGINEER`/`TECHNICIAN` yang sudah ada. Admin = `ADMIN`.
- Route: `reports.*` (Operator) · `report-queue.*` (Admin) · `inspections.*` (Teknisi) · `cost-validation.*` (Admin) · `attachments.show`. Hak per-record di `MaintenanceRequestPolicy` (`createReport, viewReport, respondInfo, review, validateCost, inspect, approve`).
- Pemisahan tugas: pelapor, teknisi inspeksi, dan Admin yang memvalidasi tidak bisa meng-approve laporan Operator; Admin yang jadi teknisi/pelapor tidak bisa memvalidasi.
- Foto disimpan di disk privat (`storage/app/private`), disajikan lewat route yang memeriksa otorisasi.

## 7. Migrasi aman
Semua perubahan **aditif** (kolom nullable/default, tabel baru); data lama tidak diubah — request lama otomatis `source = LEGACY`.
```bash
cp .env .env.backup && mysqldump -u root -p equipment > backup_$(date +%F).sql   # BACKUP DULU
php artisan migrate --pretend        # lihat SQL tanpa menjalankan
php artisan migrate
# rollback bila perlu:  php artisan migrate:rollback --step=2
```
Jangan menjalankan `migrate:fresh`.

## 8. Menjalankan & menguji
```bash
composer install && php artisan migrate
php artisan db:seed --class=DatabaseSeeder   # opsional; membuat akun demo (ganti password!)
php artisan test                             # memakai SQLite in-memory (lihat phpunit.xml), DB development aman
php artisan serve
```
Skenario manual: `operator` buat laporan → `admin` (/report-queue) verifikasi + tugaskan teknisi → `engineer` (/inspections) terima, isi, kirim → `admin` (/cost-validation) koreksi/revisi/validasi → `supervisor` lalu `manager` approve di /maintenance/{id} → `admin` buat Work Order → teknisi mulai & selesaikan (isi biaya aktual). Setiap akun perlu izin modul yang sesuai di User Management (`maintenance` untuk Admin/Teknisi/Approver, `reports` untuk Operator).
Butuh ekstensi PHP `gd` untuk test upload foto (`UploadedFile::fake()->image`).

## 9. Hasil pengujian
**Belum dijalankan** (lihat catatan di atas). Test baru ada di `tests/Feature/OperatorReportWorkflowTest.php` (±25 skenario, mencakup butir 1–16 pada spesifikasi). Butir 17–18 (regresi Equipment, Downtime, Preventive, Sparepart, History, Dashboard) hanya tercakup oleh test lama `MaintenanceHistoryExportTest` dan pemeriksaan manual; **tidak ada test regresi baru untuk modul-modul itu**.

## 10. Pekerjaan lanjutan / risiko
1. Jalankan `migrate` + `test`, perbaiki kegagalan (kode belum pernah dieksekusi).
2. Putuskan nasib "request langsung" (lihat temuan #2).
3. Widget antrean laporan/validasi biaya di dashboard Admin & Teknisi belum dibuat (menu & halaman antrean sudah ada).
4. Biaya sparepart aktual memakai harga katalog saat WO selesai (tabel `sparepart_usages` belum menyimpan harga satuan).
5. Menyetujui ulang setelah penolakan: Supervisor/Manager mengulang dari awal tahap; belum ada batas jumlah pengajuan ulang.
6. Tampilan belum diuji di browser (responsif hanya berdasar kelas Tailwind).
7. Equipment tidak diubah otomatis saat dilaporkan; alat yang `STOPPED` hanya mencatat Downtime saat Admin menugaskan teknisi. Status `MAINTENANCE` tetap diatur Work Order seperti sebelumnya.
