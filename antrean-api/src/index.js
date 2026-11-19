const express = require('express');
require('dotenv').config();
const { default: helmet } = require('helmet');
const cors = require('cors');
const morgan = require('morgan');

const reqLog = require('./middleware/reqLog');
const logger = require('./utils/logger');
const rateLimiter = require('./utils/rateLimiter');

const router = require('./routes/router');
const dbAntrean = require('./config/dbAntrean');
const authRouter = require('./routes/authRouter');
const db = require('./config/db');

const app = express();

app.use(helmet());
app.use(cors());
app.use(reqLog);
app.use(morgan(':method :url :status :res[content-length] - :response-time ms', {
    stream: { write: (msg) => logger.http(msg.trim()) }
}));
app.use(rateLimiter);
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.use('/bpjs/antrean/v2', authRouter);
app.use('/bpjs/antrean/v2', router);

app.get('/', (req, res) => res.json({ message: 'API berjalan' }));

const PORT = process.env.PORT || 3000;

(async () => {
    try {
        console.log('🔄 Menghubungkan ke database login...');
        await db.authenticate();
        console.log('✅ DB Login connected');

        console.log('🔄 Menghubungkan ke database antrian...');
        await dbAntrean.authenticate();
        console.log('✅ DB Antrian connected');

        app.listen(PORT, () => console.log(`🚀 Server running on port ${PORT}`));
    } catch (err) {
        console.error('❌ Error starting server:', err.message);
        process.exit(1);
    }
})();
