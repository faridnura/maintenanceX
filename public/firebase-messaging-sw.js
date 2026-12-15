/**
 * Maintenance X - Firebase Cloud Messaging Service Worker
 *
 * Konfigurasi Firebase dimuat secara dinamis dari:
 * /firebase-messaging-config.js
 *
 * Pesan menggunakan DATA-ONLY payload.
 * Notifikasi ditampilkan melalui showNotification().
 */

// ==========================================================
// 1. LOAD FIREBASE CONFIGURATION
// ==========================================================

importScripts('/firebase-messaging-config.js');

if (
    !self.FIREBASE_WEB_CONFIG ||
    !self.FIREBASE_WEB_CONFIG.apiKey ||
    !self.FIREBASE_WEB_CONFIG.messagingSenderId ||
    !self.FIREBASE_WEB_CONFIG.projectId
) {
    throw new Error(
        '[Maintenance X] Konfigurasi Firebase tidak lengkap.'
    );
}

// ==========================================================
// 2. LOAD FIREBASE SDK
// ==========================================================

const FIREBASE_SDK_VERSION =
    self.FIREBASE_SDK_VERSION || '13.0.0';

const FIREBASE_SDK_URL =
    'https://www.gstatic.com/firebasejs/' +
    FIREBASE_SDK_VERSION +
    '/';

importScripts(
    FIREBASE_SDK_URL + 'firebase-app-compat.js'
);

importScripts(
    FIREBASE_SDK_URL + 'firebase-messaging-compat.js'
);

// ==========================================================
// 3. INITIALIZE FIREBASE
// ==========================================================

firebase.initializeApp(self.FIREBASE_WEB_CONFIG);

const messaging = firebase.messaging();

// ==========================================================
// 4. NOTIFICATION ASSETS
// ==========================================================

const ICON = '/icons/icon-192.png';
const BADGE = '/icons/badge-96.png';

// ==========================================================
// 5. SERVICE WORKER LIFECYCLE
// ==========================================================

self.addEventListener('install', (event) => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        self.clients.claim()
    );
});

// ==========================================================
// 6. BACKGROUND PUSH NOTIFICATION
// ==========================================================

messaging.onBackgroundMessage((payload) => {

    const data = payload.data || {};

    const title = data.title || 'Maintenance X';

    const options = {
        body: data.body || 'Ada notifikasi baru.',
        icon: ICON,
        badge: BADGE,
        data: {
            url: data.url || '/',
        },
        renotify: false,
    };

    if (data.tag) {
        options.tag = data.tag;
    }

    return self.registration.showNotification(
        title,
        options
    );
});

// ==========================================================
// 7. NOTIFICATION CLICK HANDLER
// ==========================================================

self.addEventListener('notificationclick', (event) => {

    event.notification.close();

    const rawUrl =
        event.notification.data?.url || '/';

    let targetUrl;

    try {
        targetUrl = new URL(
            rawUrl,
            self.location.origin
        );
    } catch (error) {
        targetUrl = new URL(
            '/',
            self.location.origin
        );
    }

    // Security: prevent navigation outside application origin.
    if (targetUrl.origin !== self.location.origin) {
        targetUrl = new URL(
            '/',
            self.location.origin
        );
    }

    event.waitUntil(
        (async () => {

            const windowClients =
                await self.clients.matchAll({
                    type: 'window',
                    includeUncontrolled: true,
                });

            for (const client of windowClients) {

                if (
                    new URL(client.url).origin !==
                    self.location.origin
                ) {
                    continue;
                }

                try {

                    await client.focus();

                    if ('navigate' in client) {
                        await client.navigate(
                            targetUrl.href
                        );
                    }

                    return;

                } catch (error) {
                    // Jika tab gagal difokuskan,
                    // lanjutkan ke openWindow().
                }
            }

            if (self.clients.openWindow) {
                await self.clients.openWindow(
                    targetUrl.href
                );
            }

        })()
    );
});