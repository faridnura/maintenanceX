PERBAIKAN SIDEBAR MAINTENANCE X

Masalah sebelumnya: grup Maintenance tampil seolah-olah menjadi submenu di dalam grup Laporan.

Perbaikan: blok HTML/Blade grup Maintenance dipindahkan menjadi saudara (sibling) dari grup Laporan, bukan anak/submenu Laporan. Isi, permission, route, ikon, dan submenu Maintenance tetap dipertahankan.

Urutan grup pada sidebar: Peralatan, Laporan, Maintenance (masing-masing grup terpisah).

Instalasi:
1. Backup project terlebih dahulu.
2. Ekstrak ZIP.
3. Salin folder resources ke root project Laravel (misalnya C:\laragon\www\ksp04).
4. Jalankan: php artisan view:clear && php artisan optimize:clear
5. Refresh browser dengan Ctrl+F5.

Patch ini hanya mengganti resources/views/layouts/app.blade.php. Tidak mengubah route, database, permission, atau controller.
