const { DataTypes } = require('sequelize');
const dbAntrean = require('../config/dbAntrean');
const { timestamp_format } = require('../utils/date');

const Updatefarmasi = dbAntrean.define('update_antrian_farmasi', {
    ID: {
        type: DataTypes.BIGINT.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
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
    CREATEDDATE: {
        type: DataTypes.DATE,
        defaultValue: DataTypes.NOW,
        get() {
            return timestamp_format(this.getDataValue('CREATEDDATE'));
        }
    },
}, {
    tableName: 'update_antrian_farmasi',
    timestamps: false,
    freezeTableName: true,
});

module.exports = Updatefarmasi;