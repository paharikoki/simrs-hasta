import rateLimit from 'express-rate-limit';

export const apiLimiter = rateLimit({
    windowMs: 15 * 60 * 1000, // 15 menit
    max: 500, // maksimal request
    message: { status: 'error', message: 'Too many requests, try again later.' }
});
