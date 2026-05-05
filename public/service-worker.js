const CACHE_NAME = 'solatip-v2';
const OFFLINE_URL = '/offline.html';
const APP_SHELL = [
    '/',
    '/login',
    '/kasir/dashboard',
    '/kasir/pos',
    OFFLINE_URL,
    '/manifest.webmanifest',
    '/icons/solatip.svg'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(APP_SHELL))
            .then(() => cacheViteAssets())
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys()
            .then(keys => Promise.all(keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', event => {
    if (event.request.method !== 'GET') {
        return;
    }

    const requestUrl = new URL(event.request.url);

    if (requestUrl.pathname.startsWith('/build/') || requestUrl.pathname.startsWith('/icons/')) {
        event.respondWith(cacheFirst(event.request));
        return;
    }

    if (event.request.mode === 'navigate') {
        event.respondWith(networkFirstPage(event.request));
        return;
    }

    event.respondWith(staleWhileRevalidate(event.request));
});

async function cacheViteAssets() {
    try {
        const response = await fetch('/build/manifest.json', {cache: 'no-store'});
        if (!response.ok) {
            return;
        }

        const manifest = await response.json();
        const assets = Object.values(manifest)
            .flatMap(entry => [entry.file, ...(entry.css || [])])
            .filter(Boolean)
            .map(path => `/build/${path}`);

        const cache = await caches.open(CACHE_NAME);
        await cache.addAll(['/build/manifest.json', ...assets]);
    } catch (error) {
        // Asset build may not exist in local dev yet; app shell still works.
    }
}

async function cacheFirst(request) {
    const cached = await caches.match(request);
    if (cached) {
        return cached;
    }

    const response = await fetch(request);
    const cache = await caches.open(CACHE_NAME);
    cache.put(request, response.clone());
    return response;
}

async function networkFirstPage(request) {
    const cache = await caches.open(CACHE_NAME);

    try {
        const response = await fetch(request);
        cache.put(request, response.clone());
        return response;
    } catch (error) {
        return caches.match(request)
            .then(response => response || caches.match('/kasir/pos'))
            .then(response => response || caches.match(OFFLINE_URL));
    }
}

async function staleWhileRevalidate(request) {
    const cache = await caches.open(CACHE_NAME);
    const cached = await cache.match(request);

    const fetchPromise = fetch(request)
        .then(response => {
            cache.put(request, response.clone());
            return response;
        })
        .catch(() => cached);

    return cached || fetchPromise;
}
