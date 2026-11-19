const { DataTypes } = require('sequelize');
const db = require('../config/db');

const Jadwaldokter = db.define('m_jadwal_dokter', {
    ID: {
        type: DataTypes.INTEGER.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    IDDOKTER: {
        type: DataTypes.INTEGER,
        allowNull: false,
    },
    KDPOLY: {
        type: DataTypes.INTEGER,
        allowNull: false,
    },
    HARI: {
        type: DataTypes.STRING,
    },
    JAM_MULAI: {
        type: DataTypes.STRING,
    },
    JAM_SELESAI: {
        type: DataTypes.STRING,
    },
    KUOTA_JKN: {
        type: DataTypes.INTEGER,
    },
    KUOTA_NONJKN: {
        type: DataTypes.INTEGER,
    },
}, {
    tableName: 'm_jadwal_dokter',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Jadwaldokter;
