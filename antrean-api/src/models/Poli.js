const { DataTypes } = require('sequelize');
const db = require('../config/db');

const Poli = db.define('m_poly', {
    ID: {
        type: DataTypes.INTEGER.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    NAMA: {
        type: DataTypes.STRING,
    },
    JENISPOLY: {
        type: DataTypes.INTEGER,
    },
    KODE_BPJS: {
        type: DataTypes.STRING,
    },
}, {
    tableName: 'm_poly',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Poli;
