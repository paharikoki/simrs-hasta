import { Router } from 'express';
import { authMiddleware } from '../middlewares/auth.js';
import {
    healthCheck,
    updateQueue,
    updateQueueKlinik,
    updateQueueFarmasi,
    updateAntreanChannel,
    trigger,
    notification
} from '../controllers/queue.controller.js';

const router = Router();

router.get('/health', healthCheck);
router.post('/updateQueue', authMiddleware, updateQueue);
router.post('/updateQueueKlinik', authMiddleware, updateQueueKlinik);
router.post('/updateQueueFarmasi', authMiddleware, updateQueueFarmasi);
router.post('/updateAntreanChannel', authMiddleware, updateAntreanChannel);
router.post('/trigger', authMiddleware, trigger);
router.post('/notification', authMiddleware, notification);

export default router;