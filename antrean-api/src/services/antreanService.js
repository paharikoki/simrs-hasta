const { Op } = require("sequelize");
const dbAntrean = require("../config/dbAntrean");
const Antrean = require("../models/Antrean");
const Antreanfarmasi = require("../models/Antreanfarmasi");
const Antreanklinik = require("../models/Antreanklinik");
const Dokter = require("../models/Dokter");
const Kode = require("../models/Kode");
const Pasien = require("../models/Pasien");
const Poli = require("../models/Poli");
const Reservasi = require("../models/Reservasi");
const Updatefarmasi = require("../models/Updatefarmasi");
const Updateklinik = require("../models/Updateklinik");
const AppError = require("../utils/AppError");
const { get_hari, plus_minute, join_date } = require("../utils/date");
const { querySelect, querySelectAntrean } = require("../utils/dbQuery");
const LogTask = require("../models/LogTask");

const jadwalDokter = async (kodepoli, kodedokter, tanggalperiksa, jampraktek) => {
    const jam_praktek = jampraktek.split("-");
    if (jam_praktek.length !== 2) {
        throw new AppError("Format jampraktek harus 'HH:mm-HH:mm'", 400);
    }

    const [jam_mulai, jam_selesai] = jam_praktek.map((j) => j.trim());
    const hari = get_hari(tanggalperiksa);

    const query = `SELECT
            a.ID as IDJADWAL,
            a.HARI,
            a.JAM_MULAI,
            a.JAM_SELESAI,
            a.KUOTA_PENGUNJUNG,
            a.KUOTA_JKN,
            a.KUOTA_NONJKN,
            b.KDDOKTER_HFIS,
            b.fullname,
            c.KODE_BPJS,
            c.NAMA AS NAMAPOLI,
            d.ID AS IDUPDATE,
            d.TANGGAL,
            d.TOTAL_ANTRIAN,
            d.SISA_ANTRIAN,
            d.KUOTA_JKN AS KUOTA_JKN_DPJP,
            d.KUOTA_NONJKN AS KUOTA_NONJKN_DPJP,
            d.SISA_JKN,
            d.SISA_NONJKN,
            e.ANTRIAN
        FROM esirs_rshasta.m_jadwal_dokter a
            JOIN esirs_rshasta.v_alldokter b ON a.IDDOKTER = b.ID
            JOIN esirs_rshasta.m_poly c ON a.KDPOLY = c.ID
            LEFT JOIN esirs_rshasta_antrian.update_antrian_klinik d 
                ON c.ID = d.IDPOLY AND b.ID = d.DPJP AND d.TANGGAL = :tanggalperiksa
            LEFT JOIN (
                SELECT 
                    IDPOLY, 
                    DPJP, 
                    MAX(ANTRIAN) AS ANTRIAN
                FROM esirs_rshasta_antrian.antrian_register
                    WHERE TANGGAL = :tanggalperiksa AND STATUS = 'terpanggil'
                    GROUP BY IDPOLY, DPJP
            ) e ON c.ID = e.IDPOLY AND b.ID = e.DPJP
        WHERE
            a.HARI = :hari
            AND a.JAM_MULAI = :jam_mulai
            AND a.JAM_SELESAI = :jam_selesai
            AND b.KDDOKTER_HFIS = :kodedokter
            AND c.KODE_BPJS = :kodepoli`;
    const jadwal_dokter = await querySelect(query, { tanggalperiksa, hari, jam_mulai, jam_selesai, kodedokter,kodepoli });
    if (!jadwal_dokter || jadwal_dokter.length === 0) throw new AppError("Jadwal Dokter tidak ditemukan", 404);

    return jadwal_dokter;
};

const estimasiPoli = async (jadwaldokter, kodepoli, kodedokter, tanggalperiksa, jammulai) => {
    const query = `SELECT b.IDJADWAL, MAX(a.ESTIMASI_SELESAI) as MAX 
        FROM antrian_klinik a 
            JOIN antrian_register b ON a.IDREG_ANTRIAN = b.ID 
        WHERE b.IDPOLY = :kodepoli 
            AND b.DPJP = :kodedokter 
            AND b.TANGGAL = :tanggalperiksa 
            AND b.IDJADWAL = :jadwaldokter
        GROUP BY b.IDJADWAL`;
    const antrean_max = await querySelectAntrean(query, { kodepoli, kodedokter, tanggalperiksa, jadwaldokter });

    const date = new Date(join_date(tanggalperiksa, jammulai).getTime() + 60 * 60000);
    const mulai_bpjs = date.toTimeString().slice(0, 5);
    let jam_mulai = mulai_bpjs;
    let max = false;
    if(antrean_max?.[0]?.MAX) {
        jam_mulai = antrean_max[0].MAX;
        max = true;
    }

    console.log(jam_mulai, max, tanggalperiksa, kodepoli, kodedokter);
    const { start, end } = plus_minute(tanggalperiksa, jam_mulai, max);
    
    const timestamp = join_date(tanggalperiksa, start).getTime();
    return { timestamp, start, end };
};

const estimasiFarmasi = async (tanggalperiksa) => {
    const query = `SELECT MAX(a.ESTIMASI_SELESAI) as MAX 
        FROM antrian_farmasi a 
            JOIN antrian_register b ON a.IDREG_ANTRIAN = b.ID 
        WHERE b.TANGGAL = :tanggalperiksa AND a.STATUS = 'siap'`;
    const antrean_max = await querySelectAntrean(query, { tanggalperiksa });

    const date = new Date(new Date().getTime() + 2 * 60000);
    const mulai_new = date.toTimeString().slice(0, 5);
    let jam_mulai = mulai_new;
    let max = false;
    if(antrean_max[0].MAX) {
        jam_mulai = antrean_max[0].MAX;
        max = true;
    }
    console.log(jam_mulai, max, tanggalperiksa);
    return { start, end } = plus_minute(tanggalperiksa, jam_mulai, max, true);
}

const cekObat = async (idantrean) => {
    const query = `SELECT 
            a.NO_ANTREAN, 
            a.IDXPASIEN, 
            a.IDXDAFTAR, 
            b.RACIK 
        FROM t_pendaftaran a
            LEFT JOIN (
                SELECT 
                    a.IDXPASIEN, 
                    a.IDXDAFTAR, 
                    COALESCE(b.OBAT,0) AS RACIK 
                FROM (
                    SELECT DISTINCT 
                        IDXPASIEN, 
                        IDXDAFTAR 
                    FROM t_terapi_obat
                    UNION
                    SELECT DISTINCT 
                        IDXPASIEN, 
                        IDXDAFTAR 
                    FROM t_terapi_obat_racikan
                ) a
                    LEFT JOIN (
                        SELECT DISTINCT 
                            IDXPASIEN, 
                            IDXDAFTAR, 
                            '1' AS OBAT 
                        FROM t_terapi_obat_racikan
                    ) b ON a.IDXPASIEN = b.IDXPASIEN AND a.IDXDAFTAR = b.IDXDAFTAR
            ) b ON a.IDXPASIEN = b.IDXPASIEN AND a.IDXDAFTAR = b.IDXDAFTAR
        WHERE a.NO_ANTREAN = :idantrean`;
    const obat = await querySelect(query, { idantrean });
    if (!obat || obat.length === 0) throw new AppError("Tidak ada resep", 404);
    const o = obat[0];

    return o.RACIK;
}

const generateKodeBooking = async () => {
    const timestamp = Date.now().toString(36).toUpperCase();
    const randomPart = Math.random().toString(36).substring(2, 6).toUpperCase();
    const kode = (timestamp + randomPart).substring(0, 10);
    const reservasi = await Reservasi.findOne({ where: { KODE: kode } });
    if(reservasi) return await generateKodeBooking();
    return kode;
}

exports.getStatusAntrean = async ({ kodepoli, kodedokter, tanggalperiksa, jampraktek }) => {
    const fields = { kodepoli, kodedokter, tanggalperiksa, jampraktek }
    for (const [key, value] of Object.entries(fields)) {
        if (!value || value.toString().trim() === "") {
            throw new AppError(`Field '${key}' wajib diisi`, 422);
        }
    }

    const jadwal_dokter = await jadwalDokter(kodepoli, kodedokter, tanggalperiksa, jampraktek);
    const j = jadwal_dokter[0];
    return {
        namapoli: j.NAMAPOLI,
        namadokter: j.fullname,
        totalantrean: j.TOTAL_ANTRIAN ?? 0,
        sisaantrean: j.TOTAL_ANTRIAN ? j.SISA_ANTRIAN : j.KUOTA_PENGUNJUNG,
        antreanpanggil: j.ANTRIAN ?? null,
        sisakuotajkn: j.SISA_JKN ?? j.KUOTA_JKN,
        kuotajkn: j.KUOTA_JKN_DPJP ?? j.KUOTA_JKN,
        sisakuotanonjkn: j.SISA_NONJKN ?? j.KUOTA_NONJKN,
        kuotanonjkn: j.KUOTA_NONJKN_DPJP ?? j.KUOTA_NONJKN,
        keterangan: "",
    };
};

exports.setAmbilAntrean = async ({ nomorkartu, nik, nohp, kodepoli, norm, tanggalperiksa, kodedokter, jampraktek, jeniskunjungan, nomorreferensi }) => {
    const t = await dbAntrean.transaction();
    try {
        const fields = { nik, kodepoli, tanggalperiksa, kodedokter, jampraktek, jeniskunjungan }
        for (const [key, value] of Object.entries(fields)) {
            if (!value || value.toString().trim() === "") {
                throw new AppError(`Field '${key}' wajib diisi`, 422);
            }
        }

        const poli = await Poli.findOne({ where: { KODE_BPJS: kodepoli } });
        if (!poli) throw new AppError("Poli tidak ditemukan", 404);

        const dokter = await Dokter.findOne({ where: { KDDOKTER_HFIS: kodedokter } });
        if (!dokter) throw new AppError("Dokter tidak ditemukan", 404);

        const pasien = await Pasien.findOne({ where: { NOKTP: nik } });
        if (!pasien) {
            throw new AppError("Pasien tidak ditemukan", 202);
        }

        const tanggal = new Date().toISOString().split("T")[0];
        const pasien_baru = pasien.TGLDAFTAR == tanggal ? 1 : 0;

        const kode = await Kode.findOne({ where: { IDPOLY: poli.ID, DPJP: dokter.ID } });
        let kode_antrean = kode ? kode.KODE : 'A';

        const jadwal_dokter = await jadwalDokter(kodepoli, kodedokter, tanggalperiksa, jampraktek);
        if (!jadwal_dokter || jadwal_dokter.length === 0) {
            throw new AppError("Jadwal dokter tidak ditemukan", 404);
        }
        const j = jadwal_dokter[0];

        if(tanggal == tanggalperiksa) {
            const last_hour = join_date(tanggal, j.JAM_SELESAI);
            const date = new Date();
            if (now.getTime() > last_hour.getTime()) {
                throw new AppError("Jam dokter sudah selesai", 409);
            }
        }

        const cek_reservasi = await Reservasi.findOne({
            where: {
                IDXPASIEN: pasien.ID,
                TANGGAL: tanggalperiksa,
                IDJADWAL: j.IDJADWAL
            }
        });
        if (cek_reservasi) {
            throw new AppError("Pasien sudah memiliki reservasi pada tanggal dan jadwal tersebut", 409);
        }

        const kode_booking = await generateKodeBooking();
        
        const reservasi = await Reservasi.create({
            KODE: kode_booking,
            IDJADWAL: j.IDJADWAL,
            IDXPASIEN: pasien.ID,
            TANGGAL: tanggalperiksa,
            NOMOR_KARTU: nomorkartu,
            NOHP: nohp,
            NORM: norm,
            JENIS_RUJUKAN: jeniskunjungan,
            NOMOR_REFERENSI: nomorreferensi,
            STATUS: 'take',
            JENIS: 1,
            PASIENBARU: pasien_baru,
            SEND_ANTROL_JKN: 1,
        }, { transaction: t });

        const antrean_max = await Antrean.max('NOMOR_ANTRIAN', {
            where: {
                IDJADWAL: j.IDJADWAL,
                IDPOLY: poli.ID,
                DPJP: dokter.ID,
                TANGGAL: tanggalperiksa,
                TASK_ID: { [Op.ne]: 99 },
            },
        });
        const antrean_now = Number(antrean_max || 0) + 1;
        const antrean_text = `${kode_antrean}-${antrean_now}`;

        const antrean = await Antrean.create({
            ID_CHANNEL_DISPLAY: 1,
            ID_RESERVASI: reservasi.ID,
            IDJADWAL: j.IDJADWAL,
            IDPOLY: poli.ID,
            DPJP: dokter.ID,
            TANGGAL: tanggalperiksa,
            NOMOR_ANTRIAN: antrean_now,
            ANTRIAN: antrean_text,
            CARA_BAYAR: 2,
            STATUS: 'reservasi',
        }, { transaction: t });
        
        let sisa_jkn, sisa_nonjkn;

        if(j.IDUPDATE) {
            sisa_jkn = nomorkartu ? (Number(j.SISA_JKN) - 1) : j.SISA_JKN;
            sisa_nonjkn = nomorkartu ? j.SISA_NONJKN : (Number(j.SISA_NONJKN) - 1);
            await Updateklinik.update({
                TOTAL_ANTRIAN: Number(j.TOTAL_ANTRIAN) + 1,
                SISA_ANTRIAN: Number(j.SISA_ANTRIAN) - 1,
                SISA_JKN: sisa_jkn,
                SISA_NONJKN: sisa_nonjkn,
            }, {
                where: { ID: j.IDUPDATE },
                transaction: t,
            });
        } else {
            sisa_jkn = nomorkartu ? (Number(j.KUOTA_JKN) - 1) : j.KUOTA_JKN;
            sisa_nonjkn = nomorkartu ? j.KUOTA_NONJKN : (Number(j.KUOTA_NONJKN) - 1);
            const sisa = Number(j.KUOTA_JKN) + Number(j.KUOTA_NONJKN) - 1;
            await Updateklinik.create({
                IDJADWAL: j.IDJADWAL,
                IDPOLY: poli.ID,
                DPJP: dokter.ID,
                TANGGAL: tanggalperiksa,
                TOTAL_ANTRIAN: 1,
                SISA_ANTRIAN: sisa,
                KUOTA_JKN: j.KUOTA_JKN,
                KUOTA_NONJKN: j.KUOTA_NONJKN,
                SISA_JKN: sisa_jkn,
                SISA_NONJKN: sisa_nonjkn,
            }, { transaction: t });
        }

        const { timestamp, start, end } = await estimasiPoli(j.IDJADWAL, poli.ID, dokter.ID, tanggalperiksa, j.JAM_MULAI);

        await Antreanklinik.create({
            IDREG_ANTRIAN: antrean.ID,
            ESTIMASI_MULAI: start,
            ESTIMASI_SELESAI: end,
            STATUS: 'belum',
        }, { transaction: t });

        await Antreanfarmasi.create({
            IDREG_ANTRIAN: antrean.ID,
            STATUS: 'belum',
        }, { transaction: t });

        await t.commit();
        
        return {
            nomorantrean: antrean_text,
            angkaantrean: antrean_now,
            kodebooking: kode_booking,
            norm: norm,
            namapoli: poli.NAMA,
            namadokter: dokter.fullname,
            estimasidilayani: timestamp,
            sisakuotajkn: sisa_jkn,
            kuotajkn: j.KUOTA_JKN,
            sisakuotanonjkn: sisa_nonjkn,
            kuotanonjkn: j.KUOTA_NONJKN,
            keterangan: "Peserta harap 60 menit lebih awal guna pencatatan administrasi.",
        };
    } catch (err) {
        await t.rollback();
        throw err;
    }
};

exports.getSisaAntrean = async ({ kodebooking }) => {
    const t = await dbAntrean.transaction();
    try {
        if (!kodebooking) {
            throw new AppError("Field kodebooking wajib diisi", 422);
        }

        const reservasi = await Reservasi.findOne({ where: { KODE: kodebooking } })
        if (!reservasi) throw new AppError("Kode booking tidak ditemukan", 404);

        const query = `SELECT
                e.ANTRIAN,
                c.NAMA AS NAMA_POLY,
                d.fullname AS NAMA_DOKTER,
                g.SISA_ANTRIAN,
                h.ANTRIAN AS ANTRIAN_PANGGIL,
                f.ESTIMASI_MULAI,
                b.TANGGAL
            FROM esirs_rshasta.m_jadwal_dokter a
                JOIN reservasi b ON a.ID = b.IDJADWAL
                JOIN esirs_rshasta.m_poly c ON a.KDPOLY = c.ID
                JOIN esirs_rshasta.v_alldokter d ON a.IDDOKTER = d.ID
                JOIN antrian_register e ON b.ID = e.ID_RESERVASI
                JOIN antrian_klinik f ON e.ID = f.IDREG_ANTRIAN
                LEFT JOIN update_antrian_klinik g ON c.ID = g.IDPOLY AND d.ID = g.DPJP AND g.TANGGAL = b.TANGGAL
                LEFT JOIN (
                    SELECT 
                        IDPOLY, 
                        DPJP, 
                        TANGGAL,
                        MAX(ANTRIAN) AS ANTRIAN
                    FROM antrian_register
                        WHERE TANGGAL = '2025-12-4' AND STATUS = 'terpanggil'
                    GROUP BY IDPOLY, DPJP, TANGGAL
                ) h ON c.ID = h.IDPOLY AND d.ID = h.DPJP AND b.TANGGAL = h.TANGGAL
            WHERE b.KODE = :kodebooking`;
        const tanggal = new Date().toISOString().split("T")[0];
        const data = await querySelectAntrean(query, { kodebooking, tanggal });
        const d = data[0];
        if (!d) throw new AppError("Antrean tidak ditemukan", 404);

        let tunggu = null;
        if (d.ESTIMASI_MULAI && d.TANGGAL) {
            const estimasi = join_date(d.TANGGAL, d.ESTIMASI_MULAI);
            const now = new Date();
            tunggu = estimasi.getTime() - now.getTime();
            if (tunggu < 0) tunggu = 0;
        }

        await t.commit();
        
        return {
            nomorantrean: d.ANTRIAN,
            namapoli: d.NAMA_POLY,
            namadokter: d.NAMA_DOKTER,
            sisaantrean: d.SISA_ANTRIAN ?? null,
            antreanpanggil: d.ANTRIAN_PANGGIL ?? null,
            waktutunggu: tunggu,
            keterangan: "",
        };
    } catch (err) {
        await t.rollback();
        throw err;
    }
};

exports.setBatalAntrean = async ({ kodebooking, keterangan }) => {
    const t = await dbAntrean.transaction();
    try {
        const fields = { kodebooking, keterangan };
        for (const [key, value] of Object.entries(fields)) {
            if (!value || value.toString().trim() === "") {
                throw new AppError(`Field '${key}' wajib diisi`, 422);
            }
        }

        const reservasi = await Reservasi.findOne({ where: { KODE: kodebooking } });
        if (!reservasi) throw new AppError("Kode booking tidak ditemukan", 404);

        await Reservasi.update({
            STATUS: 'cancel',
            KETERANGAN_BATAL: keterangan
        }, { where: { KODE: kodebooking }, transaction: t, });

        await Antrean.update({
            TASK_ID: 99,
        }, { where: { ID_RESERVASI: reservasi.ID }, transaction: t, });

        const antrean = await Antrean.findOne({ where: { ID_RESERVASI: reservasi.ID } });
        if (!antrean) throw new AppError("Kode booking tidak ditemukan", 404);

        await LogTask.create({
            ID_ANTRIAN: antrean.ID,
            ID_TASK: 99,
            IS_SYNC: 1
        }, { transaction: t });

        const tanggal = new Date().toISOString().split("T")[0];
        const klinik = await Updateklinik.findOne({ 
            where: { 
                IDJADWAL: reservasi.IDJADWAL,
                TANGGAL: tanggal, 
            }, transaction: t, 
        });

        await Updateklinik.update({
            TOTAL_ANTRIAN: Number(klinik.TOTAL_ANTRIAN) - 1,
            SISA_ANTRIAN: Number(klinik.SISA_ANTRIAN) + 1,
            SISA_JKN: Number(klinik.SISA_JKN) + 1,
        }, {
            where: {
                ID: klinik.ID, 
            }, transaction: t,
        });

        await t.commit();
        
        return null;
    } catch (err) {
        await t.rollback();
        throw err;
    }
};

exports.setCheckIn = async ({ kodebooking }) => {
    const t = await dbAntrean.transaction();
    try {
        if (!kodebooking) {
            throw new AppError("Field kodebooking wajib diisi", 422);
        }

        const reservasi = await Reservasi.findOne({ where: { KODE: kodebooking } })
        if (!reservasi) throw new AppError("Kode booking tidak ditemukan", 404);

        await Reservasi.update({
            STATUS: 'in',
        }, { where: { KODE: kodebooking }, transaction: t, });

        await Antrean.update({
            JAM_AMBIL: new Date(),
            TASK_ID: 1,
            STATUS: 'belum'
        }, { where: { ID_RESERVASI: reservasi.ID }, transaction: t, })

        const antrean = await Antrean.findOne({ where: { ID_RESERVASI: reservasi.ID } });
        if (!antrean) throw new AppError("Kode booking tidak ditemukan", 404);

        await LogTask.create({
            ID_ANTRIAN: antrean.ID,
            ID_TASK: 1,
            IS_SYNC: 1
        }, { transaction: t });

        await t.commit();
        
        return null;
    } catch (err) {
        await t.rollback();
        throw err;
    }
};

exports.setAntreanFarmasi = async ({ kodebooking }) => {
    const t = await dbAntrean.transaction();
    try {
        if (!kodebooking) {
            throw new AppError("Field kodebooking wajib diisi", 422);
        }
        
        const tanggal = new Date().toISOString().split("T")[0];

        const query = `SELECT 
                b.ID, 
                b.ID_RESERVASI, 
                a.KODE, b.ANTRIAN, 
                c.STATUS, 
                c.JENIS_RESEP, 
                b.TASK_ID, 
                a.IDXPASIEN 
            FROM reservasi a
                JOIN antrian_register b ON a.ID = b.ID_RESERVASI
                JOIN antrian_farmasi c ON b.ID = c.IDREG_ANTRIAN
            WHERE a.KODE = :kodebooking AND a.TANGGAL = :tanggal`;
        const antrean = await querySelectAntrean(query, { kodebooking, tanggal });
        if (!antrean || antrean.length === 0) {
            throw new AppError("Kode booking tidak ditemukan", 404);
        }
        const a = antrean[0];

        if(!a.TASK_ID || a.TASK_ID < 4) throw new AppError("Task Id sebelumnya harus diselesaikan", 409);

        let jenis_resep = a.JENIS_RESEP;

        if(a.STATUS == 'belum') {
            const { start, end } = await estimasiFarmasi(tanggal);

            const racik = await cekObat(a.ID);
            jenis_resep = racik == '1' ? 'Racikan' : 'Non Racikan';

            const [affectedRows] = await Antreanfarmasi.update({
                ESTIMASI_MULAI: start,
                ESTIMASI_SELESAI: end,
                JENIS_RESEP: jenis_resep,
                STATUS: "siap",
            }, { where: { IDREG_ANTRIAN: a.ID }, transaction: t });
            if (affectedRows === 0) {
                throw new AppError("Antrean farmasi gagal", 404);
            }

            await Antrean.update({
                TASK_ID: 5,
            }, { where: { ID: a.ID }, transaction: t, });

            await LogTask.create({
                ID_ANTRIAN: a.ID,
                ID_TASK: 5,
                IS_SYNC: 1
            }, { transaction: t });

            const farmasi = await Updatefarmasi.findOne({ where: { TANGGAL: tanggal } });
            if(!farmasi) {
                await Updatefarmasi.create({
                    TANGGAL: tanggal,
                    TOTAL_ANTRIAN: 1,
                    SISA_ANTRIAN: 1,
                    CREATEDDATE: new Date(),
                }, { transaction: t });
            } else {
                await Updatefarmasi.update({
                    TOTAL_ANTRIAN: Number(farmasi.TOTAL_ANTRIAN) + 1,
                    SISA_ANTRIAN: Number(farmasi.SISA_ANTRIAN) + 1,
                }, { where: { ID: farmasi.ID }, transaction: t });
            }
        }

        await t.commit();
        
        return {
            jenisresep: jenis_resep,
            nomorantrean: a.ANTRIAN,
            keterangan: ''
        };
    } catch (err) {
        await t.rollback();
        throw err;
    }
};

exports.getAntreanFarmasi = async ({ kodebooking }) => {
    if (!kodebooking) {
        throw new AppError("Field kodebooking wajib diisi", 422);
    }

    const tanggal = new Date().toISOString().split("T")[0];
    const query = `SELECT 
            b.ID, 
            b.ID_RESERVASI, 
            a.KODE, 
            b.ANTRIAN, 
            c.ANTRIAN AS ANTRIAN_PANGGIL, 
            d.JENIS_RESEP, 
            b.TASK_ID 
        FROM reservasi a
            JOIN antrian_register b ON a.ID = b.ID_RESERVASI
            LEFT JOIN (
                SELECT 
                    a.IDPOLY, 
                    a.DPJP, 
                    MAX(a.ANTRIAN) AS ANTRIAN
                FROM antrian_register a
                    JOIN antrian_farmasi b ON a.ID = b.IDREG_ANTRIAN
                WHERE a.TANGGAL = :tanggal AND b.STATUS = 'terpanggil'
                GROUP BY a.IDPOLY, a.DPJP
            ) c ON b.IDPOLY = c.IDPOLY AND b.DPJP = c.DPJP
            JOIN antrian_farmasi d ON b.ID = d.IDREG_ANTRIAN
        WHERE a.KODE = :kodebooking`;
    const antrean = await querySelectAntrean(query, { kodebooking, tanggal });
    if (!antrean || antrean.length === 0) {
        throw new AppError("Kode booking tidak ditemukan", 404);
    }
    const a = antrean[0];

    const farmasi = await Updatefarmasi.findOne({ where: { TANGGAL: tanggal } });
    
    return {
        jenisresep: a.JENIS_RESEP ?? null,
        totalantrean: farmasi ? farmasi.TOTAL_ANTRIAN : 0,
        sisaantrean: farmasi ? farmasi.SISA_ANTRIAN : 0,
        antreanpanggil: a.ANTRIAN_PANGGIL ?? null,
        keterangan: ''
    };
};