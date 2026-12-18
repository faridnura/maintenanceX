PATCH POPUP HOVER PERALATAN - MAINTENANCE X

File dalam ZIP:
resources/views/equipment/index.blade.php

Cara pemasangan:
1. Ekstrak ZIP.
2. Salin folder resources ke C:\laragon\www\ksp04\resources dan pilih Replace/Ganti untuk file index.blade.php.
3. Jalankan dari PowerShell:
   cd C:\laragon\www\ksp04
   php artisan view:clear
   php artisan optimize:clear
4. Muat ulang halaman Peralatan dengan Ctrl + F5.

Fitur:
- Popup ringkasan muncul saat kursor diarahkan ke baris peralatan.
- Menampilkan foto jika kolom photo_path tersedia dan terisi.
- Menampilkan nomor seri dari serial_number/serial_no; jika tidak ada, memakai asset_no.
- Penanggung jawab ditampilkan bila salah satu kolom responsible_person/person_in_charge/pic tersedia; jika tidak ada akan tampil '-'.
- Tombol Lihat Detail dan Kode QR tetap tersedia.
- Popup memakai posisi fixed agar tidak terpotong oleh overflow tabel.

Catatan:
Patch ini hanya mengganti tampilan index Equipment. Tidak menjalankan migration dan tidak mengubah database.
Jika foto, nomor seri, atau penanggung jawab belum tersimpan pada database, popup akan menampilkan informasi yang tersedia saja.
