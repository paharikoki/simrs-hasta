import { Server } from 'socket.io';
import { CORS_ORIGIN } from '../config/index.js';
import logger from '../utils/logger.js';

let io;

export function initSocket(server) {
    io = new Server(server, {
        cors: { origin: CORS_ORIGIN, methods: ['GET', 'POST'] }
    });

    io.on('connection', (socket) => {
        logger.info('Client connected:', socket.id);

        socket.on('printantrean', (data) => {
            io.emit('printantrean', data);
            logger.info('printantrean emitted', { data });
        });

        socket.on('deviceId', (data) => {
            io.emit('deviceId', data);
            logger.info('deviceId emitted', { data });
        });
        
        socket.on('print', (data) => {
            io.emit('print', data);
            logger.info('print emitted', { data });
        });

        socket.on('getData', (data) => {
            io.emit('getData', data);
            logger.info('getData emitted', { data });
        });

        socket.on('disconnect', (reason) => {
            logger.info('Client disconnected:', socket.id, reason);
        });
    });

    return io;
}

export { io };
