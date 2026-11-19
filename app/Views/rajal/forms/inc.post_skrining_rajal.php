<?php
// POST handler: Simpan Skrining Rawat Jalan
$db = db_connect();
$idxdaftar = $this->request->getPost('txtidxdaftar');
$idxpasien = $this->request->getPost('txtidxpasien');
$kode_rm = $this->request->getPost('txtkode_rm');
$txtID = $this->request->getPost('txtID');

$idp = session()->get('idp');
$nama_petugas = session()->get('nama');

$TGL_SKRINING = $this->request->getPost('txttgl_skrining_db');
$JAM_SKRINING = $this->request->getPost('txtjam_skrining_db');

// collect all form values
$CARA_DATANG = $this->request->getPost('selcara_datang');

// A. Evaluasi Visual
$KONDISI_UMUM = $this->request->getPost('selKONDISI_UMUM');
$KONDISI_UMUM_STATUS = $this->request->getPost('selKONDISI_UMUM_STATUS');
$KESADARAN = $this->request->getPost('selKESADARAN');
$KESADARAN_STATUS = $this->request->getPost('selKESADARAN_STATUS');
$WARNA_KULIT = $this->request->getPost('selWARNA_KULIT');
$WARNA_KULIT_STATUS = $this->request->getPost('selWARNA_KULIT_STATUS');
$PERNAFASAN_EV = $this->request->getPost('selPERNAFASAN_EV');
$PERNAFASAN_STATUS = $this->request->getPost('selPERNAFASAN_STATUS');
$KEMAMPUAN_JALAN = $this->request->getPost('selKEMAMPUAN_JALAN');
$KEMAMPUAN_JALAN_STATUS = $this->request->getPost('selKEMAMPUAN_JALAN_STATUS');
$NYERI_HEBAT = $this->request->getPost('selNYERI_HEBAT');
$NYERI_HEBAT_STATUS = $this->request->getPost('selNYERI_HEBAT_STATUS');

// B. Anamnesis
$KELUHAN_UTAMA = $this->request->getPost('txtkeluhan_utama');
$LAMA_KELUHAN = $this->request->getPost('sellama_keluhan');
$KUNJUNGAN_PERTAMA = $this->request->getPost('selkunjungan_pertama');
$KUNJUNGAN_KE = $this->request->getPost('txtkunjungan_ke');
$DIAGNOSIS_KUNJUNGAN = $this->request->getPost('txtdiagnosis_kunjungan');
$RIWAYAT_PENYAKIT_DAHULU = $this->request->getPost('selriwayat_dahulu');
$RIWAYAT_PENYAKIT_DAHULU_TEXT = $this->request->getPost('txtriwayat_dahulu');
$RIWAYAT_ALERGI = $this->request->getPost('selalergi_skrining');
$RIWAYAT_ALERGI_TEXT = $this->request->getPost('txtalergi_skrining');

// TTV
$TD_SISTOLIK = $this->request->getPost('txttd_sistole');
$TD_DIASTOLIK = $this->request->getPost('txttd_diastole');
$NADI = $this->request->getPost('txtnadi');
$RR = $this->request->getPost('txtrr');
$SUHU = $this->request->getPost('txtsuhu');
$SPO2 = $this->request->getPost('txtspo2');

// C. Skrining Khusus
$SKR_TBC = $this->request->getPost('selskr_tbc');
$SKR_NYERI_NRS = $this->request->getPost('txtskr_nyeri_nrs');
$SKR_NYERI_KATEGORI = $this->request->getPost('selskr_nyeri_kat');
$SKR_JATUH = $this->request->getPost('selskr_jatuh');
$SKR_GERIATRI = $this->request->getPost('selskr_geriatri');
$SKOR_AMT = $this->request->getPost('txtskor_amt');

// D. Keputusan
$KEPUTUSAN = $this->request->getPost('selkeputusan');
$ALASAN_KEPUTUSAN = $this->request->getPost('txtalasan_keputusan');

$now = date('Y-m-d H:i:s');
$created_by = $idp;

$data = [
	'IDXDAFTAR' => $idxdaftar,
	'IDXPASIEN' => $idxpasien,
	'KODE_RM' => $kode_rm,
	'CARA_DATANG' => $CARA_DATANG,
	'KONDISI_UMUM' => $KONDISI_UMUM,
	'KONDISI_UMUM_STATUS' => $KONDISI_UMUM_STATUS,
	'NIP_PERAWAT' => $idp,
	'NAMA_PERAWAT' => $nama_petugas,
	'TTD_PERAWAT' => $idp,
	'KDDOKTER' => $kddokter,
	'NAMA_DOKTER' => $this->simrs->get_nama_karyawan($kddokter),
	'TTD_DOKTER' => $kddokter,
	'KELUHAN_UTAMA' => $KELUHAN_UTAMA,
	'LAMA_KELUHAN' => $LAMA_KELUHAN,
	'KUNJUNGAN_PERTAMA' => $KUNJUNGAN_PERTAMA,
	'KUNJUNGAN_KE' => $KUNJUNGAN_KE,
	'DIAGNOSIS_KUNJUNGAN' => $DIAGNOSIS_KUNJUNGAN,
	'RIWAYAT_PENYAKIT_DAHULU' => $RIWAYAT_PENYAKIT_DAHULU,
	'RIWAYAT_PENYAKIT_DAHULU_TEXT' => $RIWAYAT_PENYAKIT_DAHULU_TEXT,
	'RIWAYAT_ALERGI' => $RIWAYAT_ALERGI,
	'RIWAYAT_ALERGI_TEXT' => $RIWAYAT_ALERGI_TEXT,
	'TD_SISTOLIK' => $TD_SISTOLIK,
	'TD_DIASTOLIK' => $TD_DIASTOLIK,
	'NADI' => $NADI,
	'RR' => $RR,
	'SUHU' => $SUHU,
	'SPO2' => $SPO2,
	'SKR_TBC' => $SKR_TBC,
	'SKR_NYERI_NRS' => $SKR_NYERI_NRS,
	'SKR_NYERI_KATEGORI' => $SKR_NYERI_KATEGORI,
	'SKR_JATUH' => $SKR_JATUH,
	'SKR_GERIATRI' => $SKR_GERIATRI,
	'SKOR_AMT' => $SKOR_AMT,
	'KEPUTUSAN' => $KEPUTUSAN,
	'ALASAN_KEPUTUSAN' => $ALASAN_KEPUTUSAN,
	'TGL_SKRINING' => $TGL_SKRINING,
	'JAM_SKRINING' => $JAM_SKRINING,
	'MOD_DATE' => $now,
	'MOD_BY' => $created_by,
];
$data['KESADARAN'] = $KESADARAN;
$data['KESADARAN_STATUS'] = $KESADARAN_STATUS;
$data['WARNA_KULIT'] = $WARNA_KULIT;
$data['WARNA_KULIT_STATUS'] = $WARNA_KULIT_STATUS;
$data['PERNAFASAN_EV'] = $PERNAFASAN_EV;
$data['PERNAFASAN_STATUS'] = $PERNAFASAN_STATUS;
$data['KEMAMPUAN_JALAN'] = $KEMAMPUAN_JALAN;
$data['KEMAMPUAN_JALAN_STATUS'] = $KEMAMPUAN_JALAN_STATUS;
$data['NYERI_HEBAT'] = $NYERI_HEBAT;
$data['NYERI_HEBAT_STATUS'] = $NYERI_HEBAT_STATUS;

if ($txtID == '') {
	// insert
	$data['STATUSID'] = 1;
	$data['CREATED_DATE'] = $now;
	$data['CREATED_BY'] = $created_by;
	$db->table('t_skrining_rajal')->insert($data);
} else {
	// update
	$db->table('t_skrining_rajal')->update($data, ['ID' => $txtID]);
}
?>