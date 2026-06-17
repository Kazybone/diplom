import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
// =======================
// PWA REGISTER
// =======================

if ("serviceWorker" in navigator) {
    window.addEventListener("load", () => {
        navigator.serviceWorker.register("/sw.js")
            .then(reg => console.log("Service Worker зарегистрирован"))
            .catch(err => console.log("Ошибка регистрации SW", err));
    });
}
