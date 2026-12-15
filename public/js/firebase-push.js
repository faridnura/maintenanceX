/*
 * Maintenance X - Firebase Cloud Messaging (Sisi Halaman)
 *
 * Tanggung jawab:
 * 1. Mendaftarkan Service Worker.
 * 2. Meminta izin notifikasi.
 * 3. Mengambil FCM Token menggunakan VAPID Key.
 * 4. Mengirim token ke Laravel.
 * 5. Sinkronisasi token otomatis.
 * 6. Menonaktifkan notifikasi perangkat.
 * 7. Mengirim notifikasi pengujian.
 * 8. Menangani pesan ketika halaman aktif.
 *
 * Data dari Blade:
 * window.firebaseWebConfig
 * window.kspPush
 */

(async () => {
    'use strict';

    // =========================================================
    // 1. KONFIGURASI
    // =========================================================

    const cfg = window.firebaseWebConfig || {};
    const push = window.kspPush || {};

    const SW_URL = '/firebase-messaging-sw.js';

    const KEY_TOKEN = 'ksp_fcm_token';
    const KEY_OPTOUT = 'ksp_push_optout';
    const KEY_BANNER = 'ksp_push_banner_dismissed';

    const BANNER_SNOOZE_MS =
        7 * 24 * 60 * 60 * 1000;

    const IOS_INSTALL_MSG =
        'Di iPhone/iPad: ketuk tombol Bagikan lalu "Tambah ke Layar Utama". ' +
        'Buka Maintenance X dari ikon di Layar Utama, kemudian aktifkan notifikasi ' +
        '(butuh iOS 16.4 atau lebih baru).';

    const BANNER_DEFAULT_MSG =
        'Aktifkan notifikasi di perangkat ini agar Anda langsung tahu ' +
        'saat ada tugas, persetujuan, atau stok kritis.';

    // =========================================================
    // 2. ELEMEN UI
    // =========================================================

    const els = {
        status: document.getElementById('pushNotificationStatus'),
        enable: document.getElementById('enablePushNotification'),
        disable: document.getElementById('disablePushNotification'),
        test: document.getElementById('testPushNotification'),

        banner: document.getElementById('pushBanner'),
        bannerText: document.getElementById('pushBannerText'),
        bannerEnable: document.getElementById('pushBannerEnable'),
        bannerDismiss: document.getElementById('pushBannerDismiss'),
    };

    const hasUi = Boolean(
        els.status ||
        els.enable ||
        els.banner
    );

    // =========================================================
    // 3. UTILITAS LOCAL STORAGE
    // =========================================================

    const ls = {
        get(key) {
            try {
                return localStorage.getItem(key);
            } catch (error) {
                return null;
            }
        },

        set(key, value) {
            try {
                localStorage.setItem(key, value);
            } catch (error) {
                // Local storage tidak tersedia.
            }
        },

        del(key) {
            try {
                localStorage.removeItem(key);
            } catch (error) {
                // Local storage tidak tersedia.
            }
        },
    };

    // =========================================================
    // 4. DETEKSI BROWSER DAN PERANGKAT
    // =========================================================

    const permission = () => {
        if (!('Notification' in window)) {
            return 'denied';
        }

        return Notification.permission;
    };

    const isIOS =
        /iphone|ipad|ipod/i.test(navigator.userAgent) ||
        (
            navigator.platform === 'MacIntel' &&
            navigator.maxTouchPoints > 1
        );

    const isStandalone =
        (
            window.matchMedia &&
            window.matchMedia('(display-mode: standalone)').matches
        ) ||
        navigator.standalone === true;

    const TONES = {
        muted: '#64748b',
        ok: '#16a34a',
        warn: '#d97706',
        error: '#dc2626',
    };

    // =========================================================
    // 5. STATUS UI
    // =========================================================

    function setStatus(text, tone = 'muted') {
        if (!els.status) return;

        els.status.textContent = text;
        els.status.style.color =
            TONES[tone] || TONES.muted;
    }

    function show(element, visible) {
        if (!element) return;

        element.classList.toggle(
            'hidden',
            !visible
        );
    }

    function bannerSnoozed() {
        const timestamp =
            Number(ls.get(KEY_BANNER) || 0);

        return (
            Date.now() - timestamp <
            BANNER_SNOOZE_MS
        );
    }

    function renderBanner(state, message) {
        if (!els.banner) return;

        const ready = state === 'ready';

        const iosHint =
            state === 'unsupported' &&
            message === IOS_INSTALL_MSG;

        if (els.bannerText) {
            els.bannerText.textContent =
                ready
                    ? (message || BANNER_DEFAULT_MSG)
                    : (message || '');
        }

        show(els.bannerEnable, ready);

        show(
            els.banner,
            (ready || iosHint) && !bannerSnoozed()
        );
    }

    function render(state, message) {
        renderBanner(state, message);

        switch (state) {
            case 'unsupported':

                setStatus(message, 'warn');

                show(els.enable, false);
                show(els.disable, false);
                show(els.test, false);

                break;

            case 'denied':

                setStatus(
                    'Notifikasi diblokir di browser. ' +
                    'Buka pengaturan situs melalui ikon ' +
                    'gembok di address bar, izinkan notifikasi, ' +
                    'kemudian muat ulang halaman.',
                    'warn'
                );

                show(els.enable, false);
                show(els.disable, false);
                show(els.test, false);

                break;

            case 'active':

                setStatus(
                    message ||
                    'Push notification AKTIF di perangkat ini.',
                    'ok'
                );

                show(els.enable, false);
                show(els.disable, true);
                show(els.test, true);

                break;

            default:

                setStatus(
                    message ||
                    'Push notification belum aktif di perangkat ini.',
                    'muted'
                );

                show(els.enable, true);
                show(els.disable, false);
                show(els.test, false);
        }
    }

    // =========================================================
    // 6. REQUEST KE LARAVEL
    // =========================================================

    async function api(method, url, body) {
        if (!url) {
            throw new Error(
                'URL API Firebase belum dikonfigurasi.'
            );
        }

        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN':
                (
                    document.querySelector(
                        'meta[name="csrf-token"]'
                    ) || {}
                ).content || '',
        };

        const options = {
            method,
            credentials: 'same-origin',
            headers,
        };

        if (
            method !== 'GET' &&
            method !== 'HEAD'
        ) {
            headers['Content-Type'] =
                'application/json';

            options.body = JSON.stringify(
                body || {}
            );
        }

        const response = await fetch(
            url,
            options
        );

        let json = null;

        try {
            json = await response.json();
        } catch (error) {
            // Respons bukan JSON.
        }

        if (!response.ok) {
            let detail = null;

            if (json) {
                detail = json.message;

                if (
                    !detail &&
                    json.errors &&
                    typeof json.errors === 'object'
                ) {
                    const firstError =
                        Object.values(json.errors)[0];

                    if (Array.isArray(firstError)) {
                        detail = firstError[0];
                    }
                }
            }

            throw new Error(
                detail ||
                'Server membalas status ' +
                response.status
            );
        }

        return json || {};
    }

    // =========================================================
    // 7. CEK KONDISI PERANGKAT
    // =========================================================

    function environmentProblem() {
        if (!push.configured) {
            return (
                'Push notification belum dikonfigurasi ' +
                'di server. Periksa FIREBASE_VAPID_KEY ' +
                'dan konfigurasi Firebase di .env.'
            );
        }

        if (!window.isSecureContext) {
            return (
                'Push notification membutuhkan HTTPS. ' +
                'Buka aplikasi melalui alamat https://.'
            );
        }

        if (isIOS && !isStandalone) {
            return IOS_INSTALL_MSG;
        }

        if (
            !('serviceWorker' in navigator) ||
            !('PushManager' in window) ||
            !('Notification' in window)
        ) {
            return (
                'Browser belum mendukung push notification. ' +
                'Gunakan Chrome, Edge, Firefox, atau Safari terbaru.'
            );
        }

        return null;
    }

    // Halaman lain dan izin belum diberikan:
    // Firebase SDK tidak perlu dimuat.
    if (
        !hasUi &&
        permission() !== 'granted'
    ) {
        return;
    }

    const problem = environmentProblem();

    if (problem) {
        if (hasUi) {
            render('unsupported', problem);
        }

        return;
    }

    // =========================================================
    // 8. LOAD FIREBASE SDK
    // =========================================================

    let messaging;
    let sdk;

    try {
        const version =
            cfg.sdkVersion || '13.0.0';

        const base =
            'https://www.gstatic.com/firebasejs/' +
            version;

        const [
            appModule,
            messagingModule,
        ] = await Promise.all([
            import(
                base + '/firebase-app.js'
            ),
            import(
                base + '/firebase-messaging.js'
            ),
        ]);

        sdk = messagingModule;

        const supported =
            await sdk.isSupported();

        if (!supported) {
            if (hasUi) {
                render(
                    'unsupported',
                    'Browser ini tidak mendukung Firebase Cloud Messaging.'
                );
            }

            return;
        }

        // Gunakan Firebase App yang sudah ada
        // jika script terinisialisasi lebih dari sekali.
        const firebaseConfig = {
            apiKey: cfg.apiKey,
            authDomain: cfg.authDomain,
            projectId: cfg.projectId,
            storageBucket: cfg.storageBucket,
            messagingSenderId:
                cfg.messagingSenderId,
            appId: cfg.appId,
        };

        const existingApps =
            appModule.getApps();

        const app =
            existingApps.length > 0
                ? appModule.getApp()
                : appModule.initializeApp(
                    firebaseConfig
                );

        messaging =
            sdk.getMessaging(app);

    } catch (error) {
        console.error(
            '[FCM] Gagal memuat Firebase SDK:',
            error
        );

        if (hasUi) {
            render(
                'unsupported',
                'Gagal memuat Firebase SDK. ' +
                'Periksa koneksi internet dan akses gstatic.com.'
            );
        }

        return;
    }

    // =========================================================
    // 9. SERVICE WORKER
    // =========================================================

    async function registerServiceWorker() {
        console.log(
            '[FCM] Registrasi Service Worker:',
            SW_URL
        );

        const registration =
            await navigator.serviceWorker.register(
                SW_URL,
                {
                    scope: '/',
                    updateViaCache: 'none',
                }
            );

        const readyRegistration =
            await navigator.serviceWorker.ready;

        if (
            readyRegistration.scope !==
            registration.scope
        ) {
            throw new Error(
                'Scope Service Worker tidak sesuai.'
            );
        }

        if (!registration.active) {
            throw new Error(
                'Service Worker belum aktif.'
            );
        }

        console.log(
            '[FCM] Service Worker aktif:',
            registration.scope
        );

        return registration;
    }

    // =========================================================
    // 10. MENDAPATKAN FCM TOKEN
    // =========================================================

    async function obtainToken(registration) {
        if (!cfg.vapidKey) {
            throw new Error(
                'VAPID Key belum diisi. ' +
                'Periksa FIREBASE_VAPID_KEY di .env.'
            );
        }

        if (
            !registration ||
            !registration.active
        ) {
            throw new Error(
                'Service Worker belum aktif.'
            );
        }

        console.log(
            '[FCM] Meminta FCM Token...'
        );

        console.log(
            '[FCM] Project ID:',
            cfg.projectId
        );

        console.log(
            '[FCM] Service Worker:',
            registration.scope
        );

        try {
            const token =
                await sdk.getToken(
                    messaging,
                    {
                        vapidKey: cfg.vapidKey,
                        serviceWorkerRegistration:
                            registration,
                    }
                );

            if (!token) {
                throw new Error(
                    'Firebase mengembalikan token kosong.'
                );
            }

            // Token tidak ditampilkan di Console
            // untuk menjaga keamanan.
            console.log(
                '[FCM] Token berhasil diperoleh.'
            );

            return token;

        } catch (error) {
            console.error(
                '[FCM] Gagal mendapatkan token:',
                error
            );

            throw new Error(
                'Gagal mendapatkan token Firebase: ' +
                (error.message || error)
            );
        }
    }

    // =========================================================
    // 11. SINKRONISASI TOKEN KE LARAVEL
    // =========================================================

    async function syncDevice(force) {
        const registration =
            await registerServiceWorker();

        const token =
            await obtainToken(registration);

        const savedToken =
            ls.get(KEY_TOKEN);

        if (
            force ||
            !push.registered ||
            savedToken !== token
        ) {
            console.log(
                '[FCM] Menyimpan token ke server...'
            );

            await api(
                'POST',
                push.tokenUrl,
                {
                    token,
                    device_name:
                        navigator.userAgent,
                }
            );

            push.registered = true;

            console.log(
                '[FCM] Token berhasil disimpan ke server.'
            );
        }

        ls.set(KEY_TOKEN, token);

        return token;
    }

    // =========================================================
    // 12. AKTIVASI NOTIFIKASI
    // =========================================================

    async function enableFlow(button) {
        button.disabled = true;

        let stage =
            'meminta izin notifikasi';

        try {
            // Harus dipanggil langsung dari klik pengguna.
            const result =
                await Notification.requestPermission();

            if (result === 'denied') {
                render('denied');
                return;
            }

            if (result !== 'granted') {
                render(
                    'ready',
                    'Izin notifikasi belum diberikan.'
                );

                return;
            }

            setStatus(
                'Mendaftarkan perangkat…'
            );

            ls.del(KEY_OPTOUT);

            stage =
                'registrasi Service Worker dan FCM';

            await syncDevice(true);

            render(
                'active',
                'Push notification AKTIF di perangkat ini.'
            );

            console.log(
                '[FCM] Aktivasi berhasil.'
            );

        } catch (error) {
            console.error(
                '[FCM] Aktivasi gagal pada tahap:',
                stage
            );

            console.error(
                '[FCM] Detail error:',
                error
            );

            render(
                'ready',
                'Gagal pada tahap ' +
                stage +
                ': ' +
                (error.message || error)
            );

            if (els.status) {
                els.status.style.color =
                    TONES.error;
            }

        } finally {
            button.disabled = false;
        }
    }

    // =========================================================
    // 13. EVENT TOMBOL AKTIVASI
    // =========================================================

    if (els.enable) {
        els.enable.addEventListener(
            'click',
            () => enableFlow(els.enable)
        );
    }

    if (els.bannerEnable) {
        els.bannerEnable.addEventListener(
            'click',
            () => enableFlow(
                els.bannerEnable
            )
        );
    }

    // =========================================================
    // 14. TUTUP BANNER
    // =========================================================

    if (els.bannerDismiss) {
        els.bannerDismiss.addEventListener(
            'click',
            () => {
                ls.set(
                    KEY_BANNER,
                    String(Date.now())
                );

                show(
                    els.banner,
                    false
                );
            }
        );
    }

    // =========================================================
    // 15. NONAKTIFKAN NOTIFIKASI
    // =========================================================

    if (els.disable) {
        els.disable.addEventListener(
            'click',
            async () => {
                els.disable.disabled = true;

                try {
                    const token =
                        ls.get(KEY_TOKEN);

                    await api(
                        'DELETE',
                        push.tokenUrl,
                        token
                            ? { token }
                            : {}
                    );

                    try {
                        await sdk.deleteToken(
                            messaging
                        );
                    } catch (error) {
                        console.warn(
                            '[FCM] Token lokal mungkin sudah tidak ada.',
                            error
                        );
                    }

                    ls.del(KEY_TOKEN);

                    ls.set(
                        KEY_OPTOUT,
                        String(push.userId)
                    );

                    push.registered = false;

                    render('ready');

                    console.log(
                        '[FCM] Notifikasi dinonaktifkan.'
                    );

                } catch (error) {
                    console.error(
                        '[FCM] Gagal menonaktifkan:',
                        error
                    );

                    setStatus(
                        'Gagal menonaktifkan: ' +
                        error.message,
                        'error'
                    );

                } finally {
                    els.disable.disabled = false;
                }
            }
        );
    }

    // =========================================================
    // 16. NOTIFIKASI UJI
    // =========================================================

    if (els.test) {
        els.test.addEventListener(
            'click',
            async () => {
                els.test.disabled = true;

                try {
                    const result =
                        await api(
                            'POST',
                            push.testUrl,
                            {}
                        );

                    setStatus(
                        result.message ||
                        'Notifikasi uji dikirim.',
                        'ok'
                    );

                } catch (error) {
                    setStatus(
                        'Tes gagal: ' +
                        error.message,
                        'error'
                    );

                } finally {
                    els.test.disabled = false;
                }
            }
        );
    }

    // =========================================================
    // 17. SINKRONISASI OTOMATIS
    // =========================================================

    const optedOut =
        ls.get(KEY_OPTOUT) ===
        String(push.userId);

    if (
        permission() === 'granted' &&
        !optedOut
    ) {
        try {
            await syncDevice(false);

            if (hasUi) {
                render('active');
            }

        } catch (error) {
            console.warn(
                '[FCM] Sinkron otomatis gagal:',
                error
            );

            if (hasUi) {
                render(
                    'ready',
                    'Izin sudah diberikan tetapi pendaftaran gagal: ' +
                    error.message
                );
            }
        }

    } else if (hasUi) {
        render(
            permission() === 'denied'
                ? 'denied'
                : 'ready'
        );
    }

    // =========================================================
    // 18. NOTIFIKASI SAAT HALAMAN AKTIF
    // =========================================================

    async function showSystemNotification(data) {
        if (permission() !== 'granted') {
            return;
        }

        const registration =
            await navigator.serviceWorker.getRegistration('/');

        if (!registration) {
            console.warn(
                '[FCM] Service Worker tidak ditemukan.'
            );

            return;
        }

        await registration.showNotification(
            data.title || 'Maintenance X',
            {
                body: data.body || '',
                icon: '/icons/icon-192.png',
                badge: '/icons/badge-96.png',
                tag: data.tag || undefined,
                data: {
                    url: data.url || '/',
                },
            }
        );
    }

    // =========================================================
    // 19. PESAN FIREBASE SAAT TAB AKTIF
    // =========================================================

    if (
        permission() === 'granted' &&
        !optedOut
    ) {
        sdk.onMessage(
            messaging,
            (payload) => {
                const data =
                    payload &&
                    payload.data
                        ? payload.data
                        : {};

                const event =
                    new CustomEvent(
                        'ksp:push',
                        {
                            detail: Object.assign(
                                {
                                    handled: false,
                                },
                                data
                            ),
                        }
                    );

                window.dispatchEvent(event);

                // Layout dapat menangani toast,
                // badge, dan bunyi sendiri.
                if (!event.detail.handled) {
                    showSystemNotification(
                        data
                    ).catch(
                        (error) => {
                            console.warn(
                                '[FCM] Gagal menampilkan notifikasi:',
                                error
                            );
                        }
                    );
                }
            }
        );
    }

})();