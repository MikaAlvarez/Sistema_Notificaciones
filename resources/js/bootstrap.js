import axios from "axios";
window.axios = axios;

window.axios.defaults.headers.common["X-Requested-With"] =
    "XMLHttpRequest";

// 🔥 IMPORTAMOS SOLO ECHO (sin Pusher)
import Echo from "laravel-echo";
import Pusher from "pusher-js";

// 🔥 CONFIGURAMOS ECHO + REVERB
window.Echo = new Echo({
    broadcaster: "reverb",
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST ?? window.location.hostname,
    wsPort: Number(import.meta.env.VITE_REVERB_PORT ?? 80),
    wssPort: Number(import.meta.env.VITE_REVERB_PORT ?? 443),
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? "https") === "https",
    enabledTransports: ["ws", "wss"],
});

// ----------------------
// SISTEMA DE NOTIFICACIONES
// ----------------------

const notifCount = document.getElementById("notif-count");
const notifList = document.getElementById("notif-list");

function agregarNotificacion(texto, url = null) {
    if (!notifCount || !notifList) return;

    notifCount.classList.remove("hidden");

    let actual = parseInt(notifCount.textContent) || 0;
    notifCount.textContent = actual + 1;


    const div = document.createElement("div");
    div.classList =
        "p-2 bg-gray-100 rounded border text-sm text-gray-800 shadow-sm cursor-pointer hover:bg-gray-200 transition";

    div.textContent = texto;

    // 👇 ESTA ES LA PARTE QUE TE QUERÍAS UBICAR
    if (url) {
        div.addEventListener("click", () => {
            window.location.href = url;
        });
    }
    // ☝ Esto permite que la notificación sea clickeable

    notifList.prepend(div);

    //new Audio("/sounds/notify.mp3").play();
}


// ---- EVENTO GLOBAL ----
window.Echo.channel("notificaciones-globales")
    .listen(".global.notification", (e) => {
        agregarNotificacion("📢 " + e.message);
    });

// ---- EVENTO PRIVADO DE MENSAJES ----
const userId = window.Laravel.userId;

if (userId) {
    window.Echo.private(`messages.${userId}`)
    .listen('.NewMessageEvent', (e) => {
        agregarNotificacion(
            "💬 Nuevo mensaje de " + e.sender_name,
            `/mensajes/${e.message.sender_id}`  // ← NUEVO LINK
        );
    });
}
