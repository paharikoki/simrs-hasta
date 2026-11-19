const express = require('express');
const authController = require('../controllers/authController');
const authRouter = express.Router();

authRouter.get('/token', authController.token);

module.exports = authRouter;
