const { DataTypes } = require('sequelize');
const db = require('../config/db');
const { timestamp_format } = require('../utils/date');

const Pasien = db.define('m_pasien', {
    ID: {
        type: DataTypes.INTEGER.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    TGLDAFTAR: {
        type: DataTypes.DATEONLY,
    },
    NOMR: {
        type: DataTypes.STRING,
    },
    NAMA: {
        type: DataTypes.STRING,
    },
    TGLLAHIR: {
        type: DataTypes.DATEONLY,
    },
    JENISKELAMIN: {
        type: DataTypes.CHAR,
    },
    ALAMAT: {
        type: DataTypes.TEXT,
    },
    IDKELURAHAN: {
        type: DataTypes.INTEGER,
    },
    IDKECAMATAN: {
        type: DataTypes.INTEGER,
    },
    IDKOTA: {
        type: DataTypes.INTEGER,
    },
    IDPROVINSI: {
        type: DataTypes.INTEGER,
    },
    NOHP: {
        type: DataTypes.STRING,
    },
    NOKTP: {
        type: DataTypes.STRING,
    },
    NO_KARTU: {
        type: DataTypes.STRING,
    },
    CREATED_DATE: {
        type: DataTypes.DATE,
        defaultValue: DataTypes.NOW,
        get() {
            return timestamp_format(this.getDataValue('CREATED_DATE'));
        }
    }
}, {
    tableName: 'm_pasien',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Pasien;