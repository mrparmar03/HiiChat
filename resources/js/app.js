import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: "reverb",
    key: "local",
    wsHost: "192.168.0.12", // change if needed
    wsPort: 8080,
    forceTLS: false,
    encrypted: false,
    disableStats: true,
});

window.startChatListener = function (userId, appendMessage) {
    Echo.private(`chat.${userId}`).listen(".message.sent", (e) => {
        appendMessage(e.message);
    });
};
