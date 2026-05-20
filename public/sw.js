const CACHE_NAME = 'bnm-v1';
const STATIC_CACHE = 'bnm-static-v1';
const DYNAMIC_CACHE = 'bnm-dynamic-v1';
const RESOURCE_CACHE = 'bnm-resources-v1';

const STATIC_ASSETS = [
    '/',
    '/login',
    '/css/app.css',
    '/js/app.js',
    '/icons/icon-192x192.png',
    '/icons/icon-512x512.png'
];

// Installation - Cache des assets statiques
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then(cache => cache.addAll(STATIC_ASSETS))
            .then(() => self.skipWaiting())
    );
});

// Activation - Nettoyage des anciens caches
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames
                    .filter(name => !name.startsWith('bnm-'))
                    .map(name => caches.delete(name))
            );
        }).then(() => self.clients.claim())
    );
});

// Stratégie de fetch avec fallback offline
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Stratégie Network First pour l'API
    if (url.pathname.startsWith('/api/')) {
        event.respondWith(networkFirst(request));
        return;
    }

    // Stratégie Cache First pour les ressources statiques
    if (request.destination === 'style' ||
        request.destination === 'script' ||
        request.destination === 'image') {
        event.respondWith(cacheFirst(request));
        return;
    }

    // Stratégie Stale While Revalidate pour les pages
    event.respondWith(staleWhileRevalidate(request));
});

async function networkFirst(request) {
    try {
        const networkResponse = await fetch(request);
        const cache = await caches.open(DYNAMIC_CACHE);
        cache.put(request, networkResponse.clone());
        return networkResponse;
    } catch (error) {
        const cached = await caches.match(request);
        if (cached) return cached;
        throw error;
    }
}

async function cacheFirst(request) {
    const cached = await caches.match(request);
    if (cached) return cached;

    try {
        const networkResponse = await fetch(request);
        const cache = await caches.open(STATIC_CACHE);
        cache.put(request, networkResponse.clone());
        return networkResponse;
    } catch (error) {
        // Fallback pour les images
        if (request.destination === 'image') {
            return new Response('Image offline', { status: 503 });
        }
        throw error;
    }
}

async function staleWhileRevalidate(request) {
    const cached = await caches.match(request);

    const fetchPromise = fetch(request).then(networkResponse => {
        if (networkResponse.ok) {
            const cache = await caches.open(DYNAMIC_CACHE);
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    }).catch(() => cached);

    return cached || fetchPromise;
}

// Background Sync pour les annotations hors-ligne
self.addEventListener('sync', (event) => {
    if (event.tag === 'sync-annotations') {
        event.waitUntil(syncAnnotations());
    }
});

async function syncAnnotations() {
    const db = await openDB('bnm-offline', 1);
    const annotations = await db.getAll('pending-annotations');

    for (const annotation of annotations) {
        try {
            await fetch('/api/offline/annotations', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(annotation)
            });
            await db.delete('pending-annotations', annotation.id);
        } catch (error) {
            console.error('Sync failed for annotation:', error);
        }
    }
}

// Push notifications (optionnel)
self.addEventListener('push', (event) => {
    const data = event.data.json();
    event.waitUntil(
        self.registration.showNotification(data.title, {
            body: data.body,
            icon: '/icons/icon-192x192.png',
            badge: '/icons/icon-72x72.png',
            data: data.url
        })
    );
});