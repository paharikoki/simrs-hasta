const { DataTypes } = require('sequelize');
const dbAntrean = require('../config/dbAntrean');

const Kode = dbAntrean.define('kode_antrian', {
    ID: {
        type: DataTypes.INTEGER.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    KODE: {
        type: DataTypes.STRING,
    },
    IDPOLY: {
        type: DataTypes.INTEGER,
    },
    DPJP: {
        type: DataTypes.INTEGER,
    },
}, {
    tableName: 'kode_antrian',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Kode;