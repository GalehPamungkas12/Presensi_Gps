self.addEventListener('install', function(event) {
    console.log('Service Worker installing.');
    self.skipWaiting();
});

self.addEventListener('activate', function(event) {
    console.log('Service Worker activating.');
});

self.addEventListener('fetch', function(event) {
    // Bisa kosong atau tambahkan logika cache jika ingin
    console.log('Fetching:', event.request.url);
});
