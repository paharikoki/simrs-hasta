import { AUTH_TOKEN } from '../config/index.js';

export function authMiddleware(req, res, next) {
    if (AUTH_TOKEN) {
        const token = req.header('x-auth-token');
        if (!token || token !== AUTH_TOKEN) {
            logger.error('Unauthorized');
            return res.status(401).json({ status: 'error', message: 'Unauthorized' });
        }
    }
    next();
}