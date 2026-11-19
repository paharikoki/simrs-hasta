const Pasien = require("../models/Pasien");

exports.setPasienBaru = async (payload) => {
    const {
        nomorkartu, nik, nomorkk, nama, jeniskelamin, tanggallahir,
        nohp, alamat, kodeprop, namaprop, kodedati2, namadati2,
        kodekec, namakec, kodekel, namakel, rw, rt
    } = payload;

    const requiredFields = {
        nomorkartu, nik, nomorkk, nama, jeniskelamin, tanggallahir,
        nohp, alamat, kodeprop, namaprop, kodedati2, namadati2,
        kodekec, namakec, kodekel, namakel, rw, rt
    };

    for (const [key, value] of Object.entries(requiredFields)) {
        if (!value || value.toString().trim() === "") {
            throw new AppError(`Field '${key}' wajib diisi`, 422);
        }
    }

    if (isNaN(Date.parse(tanggallahir))) {
        throw new AppError("Format tanggal lahir tidak valid (harus YYYY-MM-DD)", 422);
    }

    const gender = ["L", "P"];
    if (!gender.includes(jeniskelamin.toUpperCase())) {
        throw new AppError("Jenis kelamin harus 'L' (Laki-laki) atau 'P' (Perempuan)", 422);
    }

    if (!/^\d{16}$/.test(nik)) throw new AppError("NIK harus 16 digit", 422);
    if (!/^\d{13,16}$/.test(nomorkartu)) throw new AppError("Nomor kartu BPJS harus antara 13-16 digit", 422);
    if (!/^\d{10,15}$/.test(nohp)) throw new AppError("Nomor HP tidak valid", 422);

    const existing = await Pasien.findOne({ where: { NOKTP: nik } });
    if (existing) throw new AppError("Pasien dengan NIK tersebut sudah terdaftar", 409);

    const max_rm = await Pasien.max('NOMR');
    const norm = (parseInt(max_rm) || 0) + 1;

    const date = new Date().toISOString().split("T")[0];

    await Pasien.create({
        TGLDAFTAR: date,
        NOMR: norm,
        NO_KARTU: nomorkartu,
        NOKTP: nik,
        NAMA: nama,
        JENISKELAMIN: jeniskelamin,
        TGLLAHIR: tanggallahir,
        NOHP: nohp,
        ALAMAT: alamat,
        IDPROVINSI: kodeprop,
        IDKOTA: kodedati2,
        IDKECAMATAN: kodekec,
        IDKELURAHAN: kodekel,
    });

    return { norm };
};