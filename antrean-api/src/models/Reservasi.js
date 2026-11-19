const { DataTypes } = require('sequelize');
const { timestamp_format } = require('../utils/date');
const dbAntrean = require('../config/dbAntrean');

const Reservasi = dbAntrean.define('reservasi', {
    ID: {
        type: DataTypes.BIGINT.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    KODE: {
        type: DataTypes.STRING,
    },
    IDJADWAL: {
        type: DataTypes.INTEGER,
    },
    IDXPASIEN: {
        type: DataTypes.INTEGER,
    },
    TANGGAL: {
        type: DataTypes.DATEONLY,
    },
    NOMOR_KARTU: {
        type: DataTypes.STRING,
    },
    NOHP: {
        type: DataTypes.STRING,
    },
    NORM: {
        type: DataTypes.STRING,
    },
    JENIS_RUJUKAN: {
        type: DataTypes.INTEGER,
    },
    NOMOR_REFERENSI: {
        type: DataTypes.STRING,
    },
    STATUS: {
        type: DataTypes.ENUM('take', 'in', 'cancel'),
        defaultValue: 'take',
    },
    KETERANGAN_BATAL: {
        type: DataTypes.TEXT,
    },
    CREATEDDATE: {
        type: DataTypes.DATE,
        defaultValue: DataTypes.NOW,
        get() {
            return timestamp_format(this.getDataValue('CREATEDDATE'));
        }
    },
    JENIS: {
        type: DataTypes.TINYINT,
    },
    PASIENBARU: {
        type: DataTypes.TINYINT,
    },
    SEND_ANTROL_JKN: {
        type: DataTypes.TINYINT,
    },
}, {
    tableName: 'reservasi',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Reservasi;
