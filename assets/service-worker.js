const CACHE_NAME = 'tec-pk-shell-v1';
const SHELL_ASSETS = [
  '/', '/index.php', '/dashboard.php', '/os_list.php', '/assets/logo.svg', '/assets/manifest.json', 'https://cdn.tailwindcss.com'
];
self.addEventListener('install', event => {
  event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(SHELL_ASSETS)));
});
self.addEventListener('activate', event => {
  event.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))));
});
self.addEventListener('fetch', event => {
  const url = new URL(event.request.url);
  if (url.pathname.startsWith('/api/')) {
    event.respondWith(fetch(event.request));
    return;
  }
  if (event.request.destination === 'image') {
    event.respondWith(caches.match(event.request).then(res => res || fetch(event.request).then(resp => {
      const clone = resp.clone();
      caches.open(CACHE_NAME).then(cache => cache.put(event.request, clone));
      return resp;
    })));
    return;
  }
  event.respondWith(caches.match(event.request).then(res => res || fetch(event.request).catch(() => caches.match('/index.php'))));
});
