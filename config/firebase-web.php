<?php

return [
    'api_key' => env('FIREBASE_API_KEY'),
    'auth_domain' => env('FIREBASE_AUTH_DOMAIN'),
    'project_id' => env('FIREBASE_PROJECT_ID'),
    'storage_bucket' => env('FIREBASE_STORAGE_BUCKET'),
    'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID'),
    'app_id' => env('FIREBASE_APP_ID'),
    'measurement_id' => env('FIREBASE_MEASUREMENT_ID'),
    'vapid_key' => env('FIREBASE_VAPID_KEY'),

    /*
    | Versi Firebase JS SDK (CDN gstatic). Dipakai SAMA oleh halaman (firebase-push.js)
    | dan service worker agar token & pesan kompatibel.
    */
    'sdk_version' => env('FIREBASE_JS_SDK_VERSION', '13.0.0'),

    /*
    | Saklar pengiriman push. false = hanya notifikasi database/in-app.
    | (Test otomatis memakai false; push juga otomatis nonaktif bila kredensial
    | Admin SDK belum ada, sehingga aplikasi tidak pernah error karena Firebase.)
    */
    'push_enabled' => env('FIREBASE_PUSH_ENABLED', true),

    /*
    | false (default, paling aman): saat logout, token push perangkat dilepas dari akun tersebut,
    |   sehingga notifikasi akun itu berhenti muncul di perangkat ini (cocok untuk perangkat bersama).
    | true: token TETAP terdaftar setelah logout, jadi push tetap masuk walau sudah logout
    |   (seperti aplikasi chat). Risiko: perangkat yang dipakai bergantian akan terus menampilkan
    |   notifikasi akun sebelumnya sampai akun lain login dan mengaktifkan push di perangkat itu.
    */
    'keep_token_on_logout' => env('FIREBASE_KEEP_TOKEN_ON_LOGOUT', false),
];