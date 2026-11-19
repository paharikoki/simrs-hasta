import http from 'http';
import app from './app.js';
import { PORT } from './config/index.js';
import { initSocket } from './sockets/index.js';

const server = http.createServer(app);

// init socket.io
initSocket(server);

server.listen(PORT, () => {
    console.log(`Socket.IO + HTTP server running on port ${PORT}`);
});
