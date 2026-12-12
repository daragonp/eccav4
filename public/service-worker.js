/**
 * Cleanup Service Worker for tezbrillante.org
 *
 * Replaces any stale browser-cached service worker that attempted to cache
 * chrome-extension:// or failing third-party embed requests, clears legacy
 * caches, and unregisters itself cleanly.
 */
self.addEventListener('install', () => {
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil((async () => {
    try {
      const keys = await caches.keys();
      await Promise.all(keys.map((key) => caches.delete(key)));
    } catch (_) {
      // Ignore cache cleanup errors
    }

    try {
      await self.registration.unregister();
    } catch (_) {
      // Ignore unregister errors
    }
  })());
});
