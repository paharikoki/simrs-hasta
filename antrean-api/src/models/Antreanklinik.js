const { DataTypes } = require('sequelize');
const dbAntrean = require('../config/dbAntrean');
const { timestamp_format } = require('../utils/date');

const Antreanklinik = dbAntrean.define('antrian_klinik', {
    ID: {
        type: DataTypes.BIGINT.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    IDREG_ANTRIAN: {
        type: DataTypes.BIGINT,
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
    tableName: 'antrian_klinik',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Antreanklinik;
