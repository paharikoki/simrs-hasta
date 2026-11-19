const { DataTypes } = require('sequelize');
const dbAntrean = require('../config/dbAntrean');
const { timestamp_format } = require('../utils/date');

const Updateklinik = dbAntrean.define('update_antrian_klinik', {
    ID: {
        type: DataTypes.BIGINT.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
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
    TOTAL_ANTRIAN: {
        type: DataTypes.INTEGER,
    },
    SISA_ANTRIAN: {
        type: DataTypes.INTEGER,
    },
    KUOTA_JKN: {
        type: DataTypes.INTEGER,
    },
    KUOTA_NONJKN: {
        type: DataTypes.INTEGER,
    },
    SISA_JKN: {
        type: DataTypes.INTEGER,
    },
    SISA_NONJKN: {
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
    tableName: 'update_antrian_klinik',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Updateklinik;