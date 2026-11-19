const jwt = require('jsonwebtoken');
const { error } = require('../utils/response');
require('dotenv').config();

module.exports = (req, res, next) => {
    const token = req.headers['x-token'];
    const username = req.headers['x-username'];
    if (!token) return res.status(401).json(error('Unauthorized', 201));

    jwt.verify(token, process.env.JWT_SECRET, (err, user) => {
        if (err) return res.status(403).json(error('Forbidden', 201));
        req.user = user;
        if(user.username !== username) return res.status(403).json(error('Forbidden', 201));
        next();
    });
};