const AppError = require("../utils/AppError");
const { querySelect } = require("../utils/dbQuery");

exports.getJadwalOperasi = async ({ tanggalawal, tanggalakhir }) => {
    if (!tanggalawal || !tanggalakhir) {
        throw new AppError("Semua field wajib diisi", 422);
    }

    const query = `SELECT 
            a.ID AS kodebooking, 
            a.TANGGAL_RENCANA_SET AS tanggaloperasi, 
            a.NAMA_OPERASI AS jenistindakan, 
            c.ID AS kodepoli, 
            c.NAMA AS namapoli, 
            0 AS terlaksana,
            b.NOKARTU AS nopeserta,
            COALESCE(a.MOD_DATE, a.CREATED_DATE) AS lastupdate
        FROM t_order_operasi a
            JOIN t_pendaftaran b ON a.IDXDAFTAR = b.IDXDAFTAR
            JOIN m_poly c ON b.KDPOLY = c.ID
        WHERE a.TANGGAL_RENCANA_SET IS NOT NULL 
            AND a.TANGGAL_RENCANA_SET >= :tanggalawal 
            AND a.TANGGAL_RENCANA_SET <= :tanggalakhir`;
    const jadwal = await querySelect(query, { tanggalawal, tanggalakhir });
    if (!jadwal || jadwal.length === 0) {
        throw new AppError("Jadwal tidak ditemukan", 404);
    }

    return {
        list: jadwal
    };
};

exports.getOperasiPasien = async ({ nopeserta }) => {
    if (!nopeserta) {
        throw new AppError("Nomor peserta wajib diisi", 422);
    }

    const query = `SELECT 
            a.ID AS kodebooking, 
            a.TANGGAL_RENCANA_SET AS tanggaloperasi, 
            a.NAMA_OPERASI AS jenistindakan, 
            c.ID AS kodepoli, 
            c.NAMA AS namapoli, 
            0 AS terlaksana
        FROM t_order_operasi a
            JOIN t_pendaftaran b ON a.IDXDAFTAR = b.IDXDAFTAR
            JOIN m_poly c ON b.KDPOLY = c.ID
        WHERE a.TANGGAL_RENCANA_SET IS NOT NULL 
            AND b.NOKARTU = :nopeserta`;
    const jadwal = await querySelect(query, { nopeserta });
    if (!jadwal || jadwal.length === 0) {
        throw new AppError("Jadwal tidak ditemukan", 404);
    }

    return {
        list: jadwal
    };
};