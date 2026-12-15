<?php

return [
    /*
    | Request langsung (alur lama): Engineer/Admin/Superadmin membuat Maintenance
    | Request yang langsung masuk PENDING_SUPERVISOR TANPA inspeksi & validasi biaya.
    | Default true agar alur lama tetap berjalan. Set false (MAINTENANCE_ALLOW_DIRECT_REQUEST=false)
    | jika perusahaan mewajibkan semua perbaikan melalui laporan Operator -> inspeksi -> validasi biaya.
    */
    'allow_direct_request' => env('MAINTENANCE_ALLOW_DIRECT_REQUEST', true),

    // Disk penyimpanan foto laporan/inspeksi (privat; disajikan lewat route berotorisasi).
    'attachment_disk' => env('MAINTENANCE_ATTACHMENT_DISK', 'local'),
];
