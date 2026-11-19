const { Sequelize } = require('sequelize');
require('dotenv').config();

const dbAntrean = new Sequelize(
    process.env.DB_ANTREAN_NAME,
    process.env.DB_ANTREAN_USER,
    process.env.DB_ANTREAN_PASS,
    {
        host: process.env.DB_ANTREAN_HOST,
        port: parseInt(process.env.DB_ANTREAN_PORT),
        dialect: 'mysql',
        timezone: '+07:00',
        logging: false,
    }
);

module.exports = dbAntrean;
