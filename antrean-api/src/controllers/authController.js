const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
const { error, success } = require('../utils/response');
const User = require('../models/User');
require('dotenv').config();

exports.token = async (req, res) => {
    try {
        const username = req.headers['x-username'];
        const password = req.headers['x-password'];

        if (!username || !password)
        return res.status(401).json(error('Username atau Password Tidak Sesuai.', 201));

        const user = await User.findOne({ where: { USERNAME: username, NAMA: 'ANTREAN_API' } });
        if (!user) return res.status(401).json(error('Username tidak terdaftar.', 201));

        const match = await bcrypt.compare(password, user.PASSWD);
        if (!match) return res.status(401).json(error('Username atau Password Tidak Sesuai.', 201));

        const token = jwt.sign(
            { id: user.ID, username: user.USERNAME },
            process.env.JWT_SECRET,
            { expiresIn: process.env.JWT_EXPIRES_IN }
        );

        return res.status(200).json(success({ token }, 'Ok', 200));
    } catch (err) {
        return res.status(500).json(error(err.message, 201, err));
    }
};
