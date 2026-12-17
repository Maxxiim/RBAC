import WebSocket, {WebSocketServer} from "ws";

const wss = new WebSocketServer({port: 8080});

const messages = [{
    id: 1, message: "Привет! Как дела?", sender: "friend",
}, {
    id: 2, message: "Всё хорошо!", sender: "me",
},];

wss.on("connection", (socket) => {
    console.log("Клиент подключился");

    socket.send(JSON.stringify(messages));

    socket.on("message", (data) => {
        const newMessage = JSON.parse(data.toString());



        const messageExists = messages.some(
            (message) => message.id === newMessage.id
        );

        if (!messageExists) {
            messages.push({
                ...newMessage,
                statusMessage: "accepted"
            });
        }

        socket.send(JSON.stringify({
            type: "ack",
            messageId: newMessage.id
        }));

        wss.clients.forEach((client) => {
            if (client.readyState === WebSocket.OPEN) {
                client.send(JSON.stringify(messages));
            }
        });
    });
});

console.log("WebSocket-сервер запущен на порту 8080");