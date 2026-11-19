import { io } from '../sockets/index.js';
import logger from '../utils/logger.js';

export const healthCheck = (req, res) => {
    logger.info('Health check called');
    res.json({ status: 'ok', time: new Date().toISOString() });
};

export const updateQueue = (req, res) => {
    try {
        const payload = req.body || {};
        io.emit('updateQueue', payload);
        logger.info('updateQueue emitted', { payload });
        res.json({ status: 'success', emitted: true });
    } catch (err) {
        logger.error('updateQueue error:', err);
        res.status(500).json({ status: 'error', message: 'Internal Server Error' });
    }
};

export const updateQueueKlinik = (req, res) => {
    try {
        const payload = req.body || {};
        io.emit('updateQueueKlinik', payload);
        logger.info('updateQueueKlinik emitted', { payload });
        res.json({ status: 'success', emitted: true });
    } catch (err) {
        logger.error('updateQueueKlinik error:', err);
        res.status(500).json({ status: 'error', message: 'Internal Server Error' });
    }
};

export const updateQueueFarmasi = (req, res) => {
    try {
        const payload = req.body || {};
        io.emit('updateQueueFarmasi', payload);
        logger.info('updateQueueFarmasi emitted', { payload });
        res.json({ status: 'success', emitted: true });
    } catch (err) {
        logger.error('updateQueueFarmasi error:', err);
        res.status(500).json({ status: 'error', message: 'Internal Server Error' });
    }
};

export const updateAntreanChannel = (req, res) => {
    try {
        const payload = req.body || {};
        io.emit('updateAntreanChannel', payload);
        logger.info('updateAntreanChannel emitted', { payload });
        res.json({ status: 'success', emitted: true });
    } catch (err) {
        logger.error('updateAntreanChannel error:', err);
        res.status(500).json({ status: 'error', message: 'Internal Server Error' });
    }
};

export const trigger = (req, res) => {
    try {
        const payload = req.body || {};
        io.emit('trigger', payload);
        logger.info('trigger emitted', { payload });
        res.json({ status: 'success', emitted: true });
    } catch (err) {
        logger.error('trigger error:', err);
        res.status(500).json({ status: 'error', message: 'Internal Server Error' });
    }
};

export const notification = (req, res) => {
    try {
        const payload = req.body || {};
        io.emit('notification', payload);
        logger.info('trigger emitted', { payload });
        res.json({ status: 'success', emitted: true });
    } catch (err) {
        logger.error('notification error:', err);
        res.status(500).json({ status: 'error', message: 'Internal Server Error' });
    }
};