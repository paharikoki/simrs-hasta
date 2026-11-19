<?php

namespace App\Libraries;

use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lbridgeantrean;
use App\Libraries\Lbpjs_vclaim;
use App\Libraries\Lbridgevclaim;

class Lapm
{
    protected $db;
    protected $dbantrian;
    protected $simrs;
    protected $mapp;
    protected $mreg;
    protected $bridgeantrean;

    public function __construct()
    {
        $this->db = db_connect();
        $this->dbantrian = db_connect('dbantrian');
        $this->simrs = new Lsimrs();
        $this->mapp = new Mapp();
        $this->mreg = new Mreg();
        $this->bridgeantrean = new Lbridgeantrean();
    }

    public function directRajalAdmission(string $kodeBooking, int $userId = 1): array
    {
        $kodeBooking = strtoupper(trim($kodeBooking));
        if ($kodeBooking === '') {
            throw new \InvalidArgumentException('Kode booking wajib diisi.');
        }

        // 1. Ambil data reservasi dan antrean terkait
        $reservasi = $this->dbantrian->table('reservasi r')
            ->select('r.*, ar.ID AS ID_ANTREAN_REG, ar.ANTRIAN, ar.ID_CHANNEL_DISPLAY, ar.NOMOR_ANTRIAN, ar.IDPOLY, ar.DPJP, jd.KDPOLY AS JADWAL_KDPOLY, jd.IDDOKTER AS JADWAL_IDDOKTER')
            ->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID', 'left')
            ->join('esirs_rshasta.m_jadwal_dokter jd', 'jd.ID = r.IDJADWAL', 'left')
            ->where('r.KODE', $kodeBooking)
            ->get()->getRowArray();

        if (empty($reservasi)) {
            throw new \RuntimeException('Data reservasi tidak ditemukan.');
        }

        if ($reservasi['STATUS'] === 'cancel') {
            throw new \RuntimeException('Antrean sudah dibatalkan.');
        }

        if ($reservasi['TANGGAL'] !== date('Y-m-d')) {
            throw new \RuntimeException('Hanya reservasi hari ini yang dapat diproses pendaftarannya.');
        }

        if ((int) ($reservasi['PASIENBARU'] ?? 0) === 1) {
            throw new \RuntimeException('Pasien baru wajib melakukan verifikasi berkas di loket pendaftaran admisi.');
        }

        // 2. Periksa apakah sudah pernah terdaftar di t_pendaftaran hari ini
        $cekDaftar = $this->db->table('t_pendaftaran')
            ->where('ID_RESERVASI', $reservasi['ID'])
            ->where('TGLREG', date('Y-m-d'))
            ->where('BATAL', 0)
            ->get()->getRowArray();

        if (!empty($cekDaftar)) {
            // Pastikan antrian klinik sudah berstatus 'siap'
            if (!empty($reservasi['ID_ANTREAN_REG'])) {
                $this->dbantrian->table('antrian_klinik')
                    ->where('IDREG_ANTRIAN', $reservasi['ID_ANTREAN_REG'])
                    ->update([
                        'STATUS' => 'siap',
                        'JAM_MULAI' => datenow(),
                    ]);
            }

            return [
                'status' => true,
                'already_admitted' => true,
                'message' => 'Pasien sudah terdaftar pada layanan rawat jalan.',
                'idxdaftar' => $cekDaftar['IDXDAFTAR'],
                'norawat' => $cekDaftar['NORAWAT'],
                'antrean' => $reservasi['ANTRIAN'] ?? $cekDaftar['NO_ANTREAN'],
                'booking' => $reservasi['KODE']
            ];
        }

        // 3. Ambil data master pasien
        $pasien = $this->db->table('m_pasien')
            ->where('ID', $reservasi['IDXPASIEN'])
            ->get()->getRowArray();

        if (empty($pasien)) {
            throw new \RuntimeException('Data rekam medis pasien tidak ditemukan di SIMRS.');
        }

        $kdPoly = $reservasi['JADWAL_KDPOLY'] ?: ($reservasi['IDPOLY'] ?: 0);
        $kdDokter = $reservasi['JADWAL_IDDOKTER'] ?: ($reservasi['DPJP'] ?: 0);
        $idCarabayar = $reservasi['CARA_BAYAR'] ?: ($pasien['IDCARABAYAR'] ?: 1);

        // Pengelompokan pasien: 2 = UMUM, 7 = Asuransi Lain (kelompok 3), selain itu = BPJS (kelompok 1)
        if ($idCarabayar == 2) {
            $kelompokPasien = 2;
            $statusBayarDetail = 'LUNAS';
            $statusBayarHeader = 'SELESAI';
            $isLunas = 1;
            $selesai = datenow();
        } else if ($idCarabayar == 7) {
            $kelompokPasien = 3;
            $statusBayarDetail = 'BELUM';
            $statusBayarHeader = 'BELUM';
            $isLunas = 0;
            $selesai = null;
        } else {
            $kelompokPasien = 1;
            $statusBayarDetail = 'BELUM';
            $statusBayarHeader = 'BELUM';
            $isLunas = 0;
            $selesai = null;
        }

        // Hitung umur pasien
        $umur = '';
        if (!empty($pasien['TGLLAHIR']) && $pasien['TGLLAHIR'] !== '0000-00-00') {
            $diff = date_diff(date_create($pasien['TGLLAHIR']), date_create('today'));
            $umur = $diff->y . ' Th ' . $diff->m . ' Bln ' . $diff->d . ' Hr';
        }

        $now = datenow();
        $today = date('Y-m-d');
        $norawat = $this->simrs->getLastNORAWAT();

        $this->db->transBegin();
        $this->dbantrian->transBegin();

        try {
            // A. Insert ke t_pendaftaran
            $dataDaftar = [
                'IDXPASIEN'           => $pasien['ID'],
                'NOMR'                => $pasien['NOMR'],
                'TGLREG'              => $today,
                'JAMREG'              => $now,
                'UMUR'                => $umur,
                'NORAWAT'             => $norawat,
                'SHIFT'               => 1,
                'PASIENBARU'          => 0,
                'KDPOLY'              => $kdPoly,
                'KDDOKTER'            => $kdDokter,
                'DPJP'                => $kdDokter,
                'BATAL'               => 0,
                'IDCARABAYAR'         => $idCarabayar,
                'IDKELOMPOK_PASIEN'   => $kelompokPasien,
                'NOKARTU'             => $reservasi['NOMOR_KARTU'] ?: ($pasien['NO_KARTU'] ?? ''),
                'KDRUJUK'             => $reservasi['JENIS_RUJUKAN'] ?: 1,
                'NORUJUK'             => $reservasi['NOMOR_REFERENSI'] ?: '',
                'NO_KONTROL'          => ((string)$reservasi['JENIS_RUJUKAN'] === '3') ? ($reservasi['NOMOR_REFERENSI'] ?: '') : '',
                'KELAS_RAWAT'         => 5,
                'JNS_RAWAT'           => 3,
                'ID_ANTREAN'          => $reservasi['ID_ANTREAN_REG'] ?? null,
                'NO_ANTREAN'          => $reservasi['ANTRIAN'] ?? '',
                'JAM_AMBIL'           => $reservasi['CREATEDDATE'] ?? $now,
                'JAM_PANGGIL'         => $now,
                'SELISIH_PANGGIL'     => '00:00:00',
                'ISRESERVASI'         => 1,
                'ID_RESERVASI'        => $reservasi['ID'],
                'KODE_RESERVASI'      => $reservasi['KODE'],
                'CREATED_BY'          => $userId,
                'CREATED_DATE'        => $now,
            ];
            $this->db->table('t_pendaftaran')->insert($dataDaftar);
            $idxDaftar = $this->db->insertID();

            // B. Insert ke t_pendaftaran_iso (Pencatatan SLA ISO)
            $this->db->table('t_pendaftaran_iso')->insert([
                'IDXDAFTAR'    => $idxDaftar,
                'IDXPASIEN'    => $pasien['ID'],
                'START_DAFTAR' => $now,
                'STOP_DAFTAR'  => $now,
                'KDPOLY'       => $kdPoly,
            ]);

            // C. Insert Billing Karcis Poli & Konsul Dokter
            $defaultTarif = $this->mapp->get_default_tarif($kdPoly, $kelompokPasien);
            $totalBilling = 0;
            if (!empty($defaultTarif)) {
                foreach ($defaultTarif->getResultArray() as $dt) {
                    $idTarifArr = explode(',', (string) ($dt['ID_TARIF'] ?? ''));
                    foreach ($idTarifArr as $singleIdTarif) {
                        $singleIdTarif = trim($singleIdTarif);
                        if ($singleIdTarif === '') continue;
                        $tarifNominal = (float) $this->simrs->get_tarif_nominal($singleIdTarif, $kelompokPasien);
                        $totalBilling += $tarifNominal;
                        $this->db->table('t_billing_detail')->insert([
                            'IDTARIF'       => $singleIdTarif,
                            'NORAWAT'       => $norawat,
                            'IDXPASIEN'     => $pasien['ID'],
                            'IDXDAFTAR'     => $idxDaftar,
                            'KDPOLY'        => $kdPoly,
                            'SHIFT'         => 1,
                            'PETUGAS_INPUT' => $userId,
                            'CARABAYAR'     => $idCarabayar,
                            'UNIT'          => $dt['ID_UNIT'] ?? 0,
                            'QTY'           => 1,
                            'TARIFRS'       => $tarifNominal,
                            'JENIS_LAYANAN' => 3,
                            'STATUS'        => $statusBayarDetail,
                            'KDDOKTER'      => $kdDokter,
                            'TGL_BAYAR'     => $today,
                            'CREATED_DATE'  => $now,
                            'CREATED_BY'    => $userId,
                            'MULAI'         => $now,
                            'SELESAI'       => $selesai
                        ]);
                    }
                }
            }

            // D. Insert Header t_billing
            $this->db->table('t_billing')->insert([
                'NORAWAT'      => $norawat,
                'IDXPASIEN'    => $pasien['ID'],
                'IDXDAFTAR'    => $idxDaftar,
                'TGLBAYAR'     => $today,
                'JAMBAYAR'     => date('H:i:s'),
                'SHIFT'        => 1,
                'TOTTARIFRS'   => $totalBilling,
                'CARABAYAR'    => $idCarabayar,
                'STATUS'       => $statusBayarHeader,
                'LUNAS'        => $isLunas,
                'CREATED_DATE' => $now,
                'CREATED_BY'   => $userId
            ]);

            // E. Update status reservasi dan antrian_register
            $this->dbantrian->table('reservasi')
                ->where('ID', $reservasi['ID'])
                ->update(['STATUS' => 'in']);

            if (!empty($reservasi['ID_ANTREAN_REG'])) {
                $this->dbantrian->table('antrian_register')
                    ->where('ID', $reservasi['ID_ANTREAN_REG'])
                    ->update([
                        'CARA_BAYAR' => $idCarabayar,
                        'TASK_ID'    => 3,
                        'STATUS'     => 'terpanggil'
                    ]);

                // F. Catat Log Task 3 (Akhir Layanan Admisi / Masuk Waktu Tunggu Poli)
                $this->dbantrian->table('log_task')->insert([
                    'IDXDAFTAR'   => $idxDaftar,
                    'ID_ANTRIAN'  => $reservasi['ID_ANTREAN_REG'],
                    'ID_TASK'     => 3,
                    'JAM_UPDATED' => $now,
                    'CREATED_BY'  => $userId
                ]);

                // G. Update antrian_klinik ke status 'siap' (Aktif di layar panggil ruang dokter)
                $this->dbantrian->table('antrian_klinik')
                    ->where('IDREG_ANTRIAN', $reservasi['ID_ANTREAN_REG'])
                    ->update([
                        'STATUS'    => 'siap',
                        'JAM_MULAI' => $now
                    ]);
            }

            $this->db->transCommit();
            $this->dbantrian->transCommit();

            // H. Tahap Selanjutnya: Create SEP BPJS (Jika pasien BPJS)
            $sepResult = null;
            if ($kelompokPasien == 1) { // 1 = Pasien BPJS
                try {
                    $sepResult = $this->createSepForAdmission($idxDaftar, $reservasi, $pasien, $kdPoly, $kdDokter);
                } catch (\Throwable $sepError) {
                    log_message('error', 'Gagal create SEP APM (Exception): ' . $sepError->getMessage());
                    $sepResult = [
                        'status'  => false,
                        'message' => $sepError->getMessage()
                    ];
                }
            }

            return [
                'status'      => true,
                'message'     => 'Pendaftaran rawat jalan berhasil diproses. Pasien langsung masuk ke antrean poli.',
                'idxdaftar'   => $idxDaftar,
                'norawat'     => $norawat,
                'antrean'     => $reservasi['ANTRIAN'] ?? '',
                'booking'     => $reservasi['KODE'],
                'sep'         => $sepResult['noSep'] ?? null,
                'sep_status'  => $sepResult['status'] ?? false,
                'sep_message' => $sepResult['message'] ?? ($kelompokPasien != 1 ? 'Pasien Non-BPJS' : 'Belum dibuat')
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            $this->dbantrian->transRollback();
            throw $e;
        }
    }

    public function createSepForAdmission(int $idxDaftar, array $reservasi, array $pasien, int $kdPoly, int $kdDokter): array
    {
        $noKartu = trim((string)($reservasi['NOMOR_KARTU'] ?: ($pasien['NO_KARTU'] ?? '')));
        if ($noKartu === '') {
            return ['status' => false, 'message' => 'Nomor kartu BPJS tidak tersedia'];
        }

        // Cek apakah NO_SEP sudah ada (idempotensi)
        $existing = $this->db->table('t_pendaftaran')
            ->select('NO_SEP')
            ->where('IDXDAFTAR', $idxDaftar)
            ->get()->getRowArray();
        if (!empty($existing['NO_SEP'])) {
            return ['status' => true, 'noSep' => $existing['NO_SEP'], 'message' => 'SEP sudah pernah dibuat'];
        }

        // Master Poli BPJS
        $poly = $this->db->table('m_poly')
            ->select('KODE_BPJS, EKSEKUTIF')
            ->where('ID', $kdPoly)
            ->get()->getRowArray();
        $kodePoliBpjs = trim((string)($poly['KODE_BPJS'] ?? ''));
        $poliEksekutif = (string)($poly['EKSEKUTIF'] ?? '0');

        // Master Dokter HFIS
        $dokter = $this->db->table('v_alldokter')
            ->select('KDDOKTER_HFIS')
            ->where('ID', $kdDokter)
            ->get()->getRowArray();
        $kodeDpjp = trim((string)($dokter['KDDOKTER_HFIS'] ?? ''));

        $bridgeVclaim = new Lbridgevclaim();
        $bpjsVclaim = new Lbpjs_vclaim();

        $today = date('Y-m-d');
        $jenisRujukan = (int)($reservasi['JENIS_RUJUKAN'] ?? 1);
        $nomorReferensi = trim((string)($reservasi['NOMOR_REFERENSI'] ?? ''));

        $noSurat = '';
        $noRujukan = '';
        $tglRujukan = $today;
        $ppkRujukan = defined('KODE_BPJS') ? KODE_BPJS : '0187R018';
        $asalRujukan = '1';
        $diagAwal = 'Z00.0';
        $tujuanKunj = '0';
        $asesmenPel = '';

        // Kasus 1: Surat Kontrol (SKDP / Rencana Kontrol)
        if ($jenisRujukan === 3 && $nomorReferensi !== '') {
            $noSurat = $nomorReferensi;
            $tujuanKunj = '2'; // Rencana Kontrol
            $asesmenPel = '5'; // Tujuan Kontrol

            try {
                $resKontrol = $bridgeVclaim->kontrolBySurat($noSurat);
                if (($resKontrol['code'] ?? 0) == 200) {
                    $dataKontrol = json_decode($resKontrol['response'] ?? '', true);
                    if (is_array($dataKontrol)) {
                        $sepLama = $dataKontrol['sep'] ?? [];
                        $noRujukan = $sepLama['rujukan']['noRujukan'] ?? ($sepLama['noSep'] ?? '');
                        $tglRujukan = $sepLama['rujukan']['tglRujukan'] ?? ($sepLama['tglSep'] ?? $today);
                        $ppkRujukan = $sepLama['rujukan']['ppkRujukan'] ?? (defined('KODE_BPJS') ? KODE_BPJS : '0187R018');
                        $asalRujukan = (string)($sepLama['rujukan']['asalRujukan'] ?? '2');
                        $diagAwal = trim((string)($sepLama['diagnosa'] ?? 'Z09.8'));
                        if (empty($kodeDpjp) && !empty($dataKontrol['kodeDokter'])) {
                            $kodeDpjp = $dataKontrol['kodeDokter'];
                        }
                    }
                }
            } catch (\Throwable $e) {
                log_message('error', 'APM gagal query kontrolBySurat: ' . $e->getMessage());
            }

            if (empty($noRujukan)) {
                $noRujukan = $noSurat;
            }
        } else {
            // Kasus 2: Rujukan FKTP (1) atau Rujukan Antar RS (4)
            $noRujukan = $nomorReferensi;
            $asalRujukan = ($jenisRujukan === 4) ? '2' : '1';
            $tujuanKunj = '0';
            $asesmenPel = '';

            if ($noRujukan !== '') {
                try {
                    $resRujukan = ($asalRujukan === '2')
                        ? $bridgeVclaim->rujukanByRujukanRS($noRujukan)
                        : $bridgeVclaim->rujukanByRujukan($noRujukan);

                    if (($resRujukan['code'] ?? 0) == 200) {
                        $dataRujuk = json_decode($resRujukan['response'] ?? '', true);
                        if (!empty($dataRujuk['rujukan'])) {
                            $r = $dataRujuk['rujukan'];
                            $tglRujukan = $r['tglKunjungan'] ?? $today;
                            $ppkRujukan = $r['provPerujuk']['kode'] ?? $ppkRujukan;
                            $diagAwal = trim((string)($r['diagnosa']['kode'] ?? 'Z00.0'));
                        }
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'APM gagal query rujukanByRujukan: ' . $e->getMessage());
                }
            } else {
                // Jika nomor rujukan kosong di reservasi, cari rujukan aktif peserta di BPJS
                try {
                    $resMulti = $bridgeVclaim->rujukanByNoKartuMulti($noKartu);
                    if (($resMulti['code'] ?? 0) != 200) {
                        $resMulti = $bridgeVclaim->rujukanByNoKartuMultiRS($noKartu);
                        $asalRujukan = '2';
                    }
                    if (($resMulti['code'] ?? 0) == 200) {
                        $dataMulti = json_decode($resMulti['response'] ?? '', true);
                        if (!empty($dataMulti['rujukan'][0])) {
                            $r = $dataMulti['rujukan'][0];
                            $noRujukan = $r['noKunjungan'] ?? '';
                            $tglRujukan = $r['tglKunjungan'] ?? $today;
                            $ppkRujukan = $r['provPerujuk']['kode'] ?? $ppkRujukan;
                            $diagAwal = trim((string)($r['diagnosa']['kode'] ?? 'Z00.0'));
                        }
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'APM gagal query rujukanByNoKartuMulti: ' . $e->getMessage());
                }
            }
        }

        // Ambil diagnosa ICD awal murni (kode saja, misal 'I10')
        $diagKode = trim(explode('-', $diagAwal)[0]);
        if ($diagKode === '') $diagKode = 'Z00.0';

        // Pastikan session nama tersedia untuk user pembuatan SEP
        if (!session()->get('nama')) {
            session()->set('nama', 'APM');
        }

        $nohp = trim((string)($pasien['NOHP'] ?: ($reservasi['NOHP'] ?? '08123456789')));
        $umurStr = '';
        if (!empty($pasien['TGLLAHIR']) && $pasien['TGLLAHIR'] !== '0000-00-00') {
            $diff = date_diff(date_create($pasien['TGLLAHIR']), date_create('today'));
            $umurStr = (string)$diff->y;
        }

        // Simpan data rujukan/kontrol yang berhasil didapat ke t_pendaftaran
        $this->db->table('t_pendaftaran')
            ->where('IDXDAFTAR', $idxDaftar)
            ->update([
                'NORUJUK'        => $noRujukan,
                'TGLRUJUK'       => $tglRujukan,
                'KODE_PPK_RUJUK' => $ppkRujukan,
                'ICD_AWAL'       => $diagKode,
                'NO_KONTROL'     => $noSurat,
                'KUNJUNGAN_JKN'  => $tujuanKunj,
                'ASESMEN_JKN'    => $asesmenPel,
            ]);

        // Panggil save_sep BPJS VClaim
        $save = $bpjsVclaim->save_sep(
            $noKartu,
            $today,
            '2',             // 2 = Rawat Jalan
            '3',             // Hak kelas 3 default
            '0',             // Naik kelas 0 (tidak)
            '',              // Kelas rawat naik
            '',              // Pembiayaan
            '',              // Penanggung jawab
            $pasien['NOMR'],
            $asalRujukan,
            $tglRujukan,
            $noRujukan,
            $ppkRujukan,
            'APM Mandiri',   // Catatan
            $diagKode,
            $kodePoliBpjs,
            $poliEksekutif,
            '0',             // COB
            '0',             // Katarak
            '0',             // Laka Lantas
            '',              // No LP
            '',              // Tgl Kejadian
            '',              // Keterangan Laka
            '0',             // Suplesi
            '',              // No SEP Suplesi
            '',              // Kd Propinsi
            '',              // Kd Kabupaten
            '',              // Kd Kecamatan
            $tujuanKunj,
            '0',             // Flag procedure
            '',              // Kd Penunjang
            $asesmenPel,
            $noSurat,
            $kodeDpjp,
            $kodeDpjp,
            $nohp,
            $umurStr
        );

        if (!empty($save['status']) && !empty($save['data']['sep']['noSep'])) {
            $noSep = $save['data']['sep']['noSep'];
            $this->db->table('t_pendaftaran')
                ->where('IDXDAFTAR', $idxDaftar)
                ->update(['NO_SEP' => $noSep]);

            return [
                'status'  => true,
                'noSep'   => $noSep,
                'message' => 'SEP berhasil dibuat: ' . $noSep
            ];
        }

        $errMsg = $save['message'] ?? 'Gagal membuat SEP BPJS';
        log_message('error', "APM direct admission gagal create SEP (IDX: {$idxDaftar}): " . $errMsg);

        return [
            'status'  => false,
            'message' => $errMsg
        ];
    }
}
