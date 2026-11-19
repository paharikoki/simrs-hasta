const { DataTypes } = require('sequelize');
const db = require('../config/db');

const User = db.define('setting_bridging', {
  ID: {
    type: DataTypes.INTEGER.UNSIGNED,
    autoIncrement: true,
    primaryKey: true,
  },
  NAMA: {
    type: DataTypes.STRING,
  },
  USERNAME: {
    type: DataTypes.STRING,
  },
  PASSWD: {
    type: DataTypes.STRING,
  },
}, {
  tableName: 'setting_bridging',
  timestamps: false,
  freezeTableName: true,
});

module.exports = User;
