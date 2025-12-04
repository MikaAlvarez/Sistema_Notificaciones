import Echo from 'laravel-echo';

window.Echo = new Echo({
    broadcaster: 'reverb',

    key: import.meta.env.VITE_REVERB_APP_KEY,

    wsHost: import.meta.env.VITE_REVERB_HOST ?? window.location.hostname,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 8080,

    forceTLS: false,
    enabledTransports: ['ws', 'wss'],
});

// Identificar usuario autenticado
const userId = window.Laravel.userId;

if (userId) {
    window.Echo.private(`messages.${userId}`)
        .listen('NewMessageEvent', (e) => {
            if (window.mensajeCallback) {
                window.mensajeCallback(e.message);
            }
        });
}

window.Echo.channel('notificaciones')
    .listen('GlobalNotificationEvent', (e) => {
        alert("🔔 Notificación global:\n" + e.message);
    });
