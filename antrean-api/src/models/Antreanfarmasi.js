const { DataTypes } = require('sequelize');
const dbAntrean = require('../config/dbAntrean');
const { timestamp_format } = require('../utils/date');

const Antreanfarmasi = dbAntrean.define('antrian_farmasi', {
    ID: {
        type: DataTypes.BIGINT.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    IDREG_ANTRIAN: {
        type: DataTypes.INTEGER,
    },
    ESTIMASI_MULAI: {
        type: DataTypes.STRING,
    },
    ESTIMASI_SELESAI: {
        type: DataTypes.STRING,
    },
    STATUS: {
        type: DataTypes.ENUM('belum', 'siap', 'terpanggil', 'selesai'),
        defaultValue: 'belum',
    },
    CREATEDDATE: {
        type: DataTypes.DATE,
        defaultValue: DataTypes.NOW,
        get() {
            return timestamp_format(this.getDataValue('CREATEDDATE'));
        }
    },
}, {
    tableName: 'antrian_farmasi',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Antreanfarmasi;
