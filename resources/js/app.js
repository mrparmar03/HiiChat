import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

// Create INSTANCE
window.Echo = new Echo({
    broadcaster: "reverb",
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT,
    forceTLS: false,

    authEndpoint: "/broadcasting/auth",

    auth: {
        headers: {
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content"),
        },
    },

    enabledTransports: ["ws"],
});

console.log("Echo ready");

document.addEventListener("DOMContentLoaded", () => {
    if (!window.chatConfig) return;

    const echo = window.Echo; // ✅ IMPORTANT
    const { userId, friendId, csrf } = window.chatConfig;

    const chatBody = document.getElementById("chatBody");
    const input = document.getElementById("messageInput");
    const sendBtn = document.getElementById("sendBtn");

    function appendMessage(msg) {
        const div = document.createElement("div");
        div.className =
            "message " + (msg.sender_id === userId ? "me" : "other");
        div.innerText = msg.message;
        chatBody.appendChild(div);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    // Load messages
    fetch(`/chat/${friendId}`)
        .then((res) => res.json())
        .then((data) => data.forEach(appendMessage));

    // Send message
    sendBtn.onclick = () => {
        const text = input.value.trim();
        if (!text) return;

        fetch("/chat/send", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrf,
            },
            body: JSON.stringify({
                receiver_id: friendId,
                message: text,
            }),
        });

        input.value = "";
    };

    // ✅ REALTIME LISTENER (FIXED)
    echo.private(`chat.${userId}`).listen(".message.sent", (e) => {
        appendMessage(e.message);
    });
});
