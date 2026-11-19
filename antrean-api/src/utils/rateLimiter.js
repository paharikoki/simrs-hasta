const { default: rateLimit } = require("express-rate-limit");

module.exports = rateLimit({
    windowMs: 15 * 60 * 1000, // 15 menit
    max: 100, // maksimal request
    message: { status: 'error', message: 'Too many requests, try again later.' }
});
