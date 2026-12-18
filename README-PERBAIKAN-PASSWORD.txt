PATCH PERBAIKAN UBAH PASSWORD - MAINTENANCE X

Masalah:
Tombol Reset Password hanya membuat password acak. Admin tidak memiliki form untuk menentukan password baru sendiri.

Perbaikan:
- Menambahkan tombol "Ubah Password" pada setiap pengguna.
- Tombol membuka modal tanpa pindah halaman.
- Admin dapat memasukkan password baru dan konfirmasi password.
- Password minimal 8 karakter dan disimpan menggunakan Hash::make Laravel.
- Hanya SUPERADMIN yang dapat mengubah password akun SUPERADMIN.
- Password lama tidak pernah ditampilkan karena disimpan sebagai hash.
- Fitur Reset Password acak yang lama tetap tersedia.

INSTALASI:
1. Backup project terlebih dahulu.
2. Ekstrak ZIP.
3. Salin folder app, resources, dan routes ke C:\laragon\www\ksp04\ (gabungkan folder, Replace file yang diminta).
4. Jalankan dari folder project:
   php artisan route:clear
   php artisan view:clear
   php artisan optimize:clear
5. Refresh halaman Manajemen Pengguna dengan Ctrl+F5.

CATATAN:
Patch ini menambah route POST /users/{user}/change-password dengan nama users.password.change.
Tidak memerlukan migration.
Pastikan akun yang sedang login memiliki permission users.
Jika lupa password akun sendiri dan tidak bisa login, halaman Manajemen Pengguna tidak dapat digunakan; lakukan pemulihan akun melalui prosedur admin/server yang sah.
