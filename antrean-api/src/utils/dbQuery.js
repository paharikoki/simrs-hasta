const { Sequelize } = require("sequelize");
const dbAntrean = require("../config/dbAntrean");
const db = require("../config/db");

exports.querySelectAntrean = async (query, params) => {
    const data = await dbAntrean.query(query, {
        replacements: params,
        type: Sequelize.QueryTypes.SELECT,
    });
    return data;
}

exports.querySelect = async (query, params) => {
    const data = await db.query(query, {
        replacements: params,
        type: Sequelize.QueryTypes.SELECT,
    });
    return data;
}