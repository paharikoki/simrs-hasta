import express from 'express';
import helmet from 'helmet';
import cors from 'cors';
import morgan from 'morgan';
import logger from './utils/logger.js';
import { CORS_ORIGIN } from './config/index.js';
import queueRoutes from './routes/queue.routes.js';
import { apiLimiter } from './middlewares/rateLimiter.js';
import { requestLogger } from './utils/requestLogger.js';


const app = express();

app.use(helmet());
app.use(cors({ origin: CORS_ORIGIN, credentials: true }));
app.use(express.json());
app.use(requestLogger);
app.use(morgan(':method :url :status :res[content-length] - :response-time ms', {
    stream: {
        write: (message) => logger.info(message.trim())
    }
}));
app.use(apiLimiter);

// Routes
app.use('/', queueRoutes);

export default app;
