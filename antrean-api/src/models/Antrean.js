const { DataTypes } = require('sequelize');
const dbAntrean = require('../config/dbAntrean');
const { timestamp_format } = require('../utils/date');

const Antrean = dbAntrean.define('antrian_register', {
    ID: {
        type: DataTypes.BIGINT.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    ID_CHANNEL_DISPLAY: {
        type: DataTypes.INTEGER,
    },
    ID_RESERVASI: {
        type: DataTypes.BIGINT,
    },
    IDJADWAL: {
        type: DataTypes.INTEGER,
    },
    IDPOLY: {
        type: DataTypes.INTEGER,
    },
    DPJP: {
        type: DataTypes.INTEGER,
    },
    TANGGAL: {
        type: DataTypes.DATEONLY,
    },
    NOMOR_ANTRIAN: {
        type: DataTypes.INTEGER,
    },
    ANTRIAN: {
        type: DataTypes.STRING,
    },
    JAM_AMBIL: {
        type: DataTypes.DATE,
        get() {
            return timestamp_format(this.getDataValue('JAM_AMBIL'));
        }
    },
    CARA_BAYAR: {
        type: DataTypes.INTEGER,
    },
    STATUS: {
        type: DataTypes.ENUM('reservasi', 'belum', 'terpanggil', 'selesai'),
        defaultValue: 'reservasi',
    },
    TASK_ID: {
        type: DataTypes.INTEGER,
    },
    CREATEDDATE: {
        type: DataTypes.DATE,
        defaultValue: DataTypes.NOW,
        get() {
            return timestamp_format(this.getDataValue('CREATEDDATE'));
        }
    },
}, {
    tableName: 'antrian_register',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Antrean;
