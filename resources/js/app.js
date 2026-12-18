import Alpine from 'alpinejs';
window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('cartCount', 0);
    Alpine.store('cart', {
        items: [],
    });
});

Alpine.start();

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker
            .register('/sw.js', {
                scope: '/'
            })
            .then((registration) => {
                console.log(
                    'Warmindo PWA berhasil didaftarkan:',
                    registration.scope
                );
            })
            .catch((error) => {
                console.error(
                    'Warmindo PWA gagal:',
                    error
                );
            });
    });
}