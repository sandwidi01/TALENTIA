import { precacheAndRoute, cleanupOutdatedCaches } from 'workbox-precaching';
import { registerRoute } from 'workbox-routing';
import { CacheFirst, NetworkFirst, StaleWhileRevalidate } from 'workbox-strategies';
import { ExpirationPlugin } from 'workbox-expiration';
import { BackgroundSyncPlugin } from 'workbox-background-sync';

// 1. Pre-cache des assets statiques
precacheAndRoute(self.__WB_MANIFEST || []);
cleanupOutdatedCaches();

// 2. Polices Google Fonts (CacheFirst — rarement modifiées)
registerRoute(
    ({ url }) => url.origin === 'https://fonts.gstatic.com' || url.origin === 'https://api.fontshare.com',
    new CacheFirst({
        cacheName: 'fonts-cache',
        plugins: [new ExpirationPlugin({ maxAgeSeconds: 30 * 24 * 60 * 60 })]
    })
);

// 3. Thumbnails templates (StaleWhileRevalidate)
registerRoute(
    ({ url }) => url.pathname.startsWith('/template-thumbnails/'),
    new StaleWhileRevalidate({ cacheName: 'template-thumbnails' })
);

// 4. Sauvegarde du profil — Background Sync (Offline-First critique)
const bgSyncPlugin = new BackgroundSyncPlugin('profile-sync-queue', {
    maxRetentionTime: 24 * 60  // 24 heures
});

registerRoute(
    ({ url }) => url.pathname.startsWith('/profile/update'),
    new NetworkFirst({
        cacheName: 'profile-data',
        plugins: [bgSyncPlugin],
        networkTimeoutSeconds: 5  // Bascule sur cache après 5s de timeout
    }),
    'POST'
);

// 5. Navigation offline — page de secours
registerRoute(
    ({ request }) => request.mode === 'navigate',
    new NetworkFirst({
        cacheName: 'pages',
        plugins: [new ExpirationPlugin({ maxEntries: 10 })]
    })
);

// 6. API responses (NetworkFirst avec fallback)
registerRoute(
    ({ url }) => url.pathname.startsWith('/api/'),
    new NetworkFirst({
        cacheName: 'api-cache',
        plugins: [new ExpirationPlugin({ maxEntries: 50, maxAgeSeconds: 300 })]
    })
);
