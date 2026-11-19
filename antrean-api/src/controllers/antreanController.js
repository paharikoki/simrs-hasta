const { getStatusAntrean, setAmbilAntrean, getSisaAntrean, setBatalAntrean, setCheckIn, setAntreanFarmasi, getAntreanFarmasi } = require("../services/antreanService");
const { getJadwalOperasi, getOperasiPasien } = require("../services/operasiService");
const { setPasienBaru } = require("../services/pasienService");
const AppError = require("../utils/AppError");
const { success, error } = require("../utils/response");

exports.status_antrean = async (req, res) => {
  try {
    const data = await getStatusAntrean(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};

exports.ambil_antrean = async (req, res) => {
  try {
    const data = await setAmbilAntrean(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    const statusRes = status == 202 ? 202 : 201;
    return res.status(status).json(error(message, statusRes, err));
  }
};

exports.sisa_antrean = async (req, res) => {
  try {
    const data = await getSisaAntrean(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};

exports.batal_antrean = async (req, res) => {
  try {
    const data = await setBatalAntrean(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};
exports.checkin = async (req, res) => {
  try {
    const data = await setCheckIn(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};

exports.pasien_baru = async (req, res) => {
  try {
    const data = await setPasienBaru(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};

exports.jadwal_operasi = async (req, res) => {
  try {
    const data = await getJadwalOperasi(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};

exports.jadwal_operasi_pasien = async (req, res) => {
  try {
    const data = await getOperasiPasien(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};

exports.ambil_antrean_farmasi = async (req, res) => {
  try {
    const data = await setAntreanFarmasi(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};

exports.status_antrean_farmasi = async (req, res) => {
  try {
    const data = await getAntreanFarmasi(req.body);
    return res.status(200).json(success(data, "Ok", 200));
  } catch (err) {
    const status = (err instanceof AppError) ? err.statusCode : 500;
    const message = (err instanceof AppError) ? err.message : "Internal server error";
    return res.status(status).json(error(message, 201, err));
  }
};