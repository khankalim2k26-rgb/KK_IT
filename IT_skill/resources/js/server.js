const io = require("socket.io")(3000, {
    cors: { origin: "*" }
});

io.on("connection", socket => {
    socket.on("join-room", (roomId, userId) => {
        socket.join(roomId);
        socket.to(roomId).emit("user-connected", userId);
    });
});