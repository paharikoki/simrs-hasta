const { DataTypes } = require('sequelize');
const dbAntrean = require('../config/dbAntrean');
const { timestamp_format } = require('../utils/date');

const LogTask = dbAntrean.define('log_task', {
    ID: {
        type: DataTypes.BIGINT.UNSIGNED,
        autoIncrement: true,
        primaryKey: true,
    },
    IDXDAFTAR: {
        type: DataTypes.INTEGER,
    },
    ID_ANTRIAN: {
        type: DataTypes.BIGINT,
    },
    ID_TASK: {
        type: DataTypes.INTEGER,
    },
    JAM_UPDATED: {
        type: DataTypes.DATE,
        defaultValue: DataTypes.NOW,
        get() {
            return timestamp_format(this.getDataValue('JAM_UPDATED'));
        }
    },
    CREATED_BY: {
        type: DataTypes.INTEGER,
    },
    IS_SYNC: {
        type: DataTypes.INTEGER,
    },
}, {
    tableName: 'log_task',
    timestamps: false,
    freezeTableName: true,
});

module.exports = LogTask;