const CACHE_NAME = "dureza-sports-cache-v1";

const urlsToCache = [
"/",
"/index.php",
"/offline.html",
"/icons/icon-192.png",
"/icons/icon-512.png"
];

self.addEventListener("install", event => {
self.skipWaiting();
event.waitUntil(
caches.open(CACHE_NAME)
.then(cache => {
return cache.addAll(urlsToCache);
})
);
});

self.addEventListener("activate", event => {
event.waitUntil(
caches.keys().then(keys => {
return Promise.all(
keys
.filter(key => key !== CACHE_NAME)
.map(key => caches.delete(key))
);
})
);
self.clients.claim();
});

self.addEventListener("fetch", event => {
event.respondWith(
fetch(event.request)
.then(response => {
return response;
})
.catch(() => {
return caches.match(event.request)
.then(response => {
return response || caches.match("/offline.html");
});
})
);
});
