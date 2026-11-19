const { DataTypes } = require('sequelize');
const db = require('../config/db');

const Dokter = db.define('v_alldokter', {
    ID: {
        type: DataTypes.INTEGER.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    FIRSTNAME: {
        type: DataTypes.STRING,
    },
    LASTNAME: {
        type: DataTypes.STRING,
    },
    GELAR_DEPAN: {
        type: DataTypes.STRING,
    },
    GELAR_BELAKANG: {
        type: DataTypes.STRING,
    },
    KDDOKTER_HFIS: {
        type: DataTypes.STRING,
    },
    fullname: {
        type: DataTypes.STRING,
    },
}, {
    tableName: 'v_alldokter',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Dokter;
