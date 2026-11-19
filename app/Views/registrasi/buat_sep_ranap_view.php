
<?php

use App\Libraries\Lbpjs_vclaim;
use App\Models\Mreg;

$mreg = new Mreg();
$this->request = \Config\Services::request();
$db = db_connect();
$bpjs = new Lbpjs_vclaim();
$idx = $this->request->getGet('idx');
$idp = $this->request->getGet('idp');
$print = $this->request->getGet('print');

$data = $db->table('t_pendaftaran a')
->select('a.*, b.KODE_BPJS,b.EKSEKUTIF, c.KDDOKTER_HFIS,d.NOHP')
->join('m_poly b', 'b.ID = a.KDPOLY', 'left')
->join('v_alldokter c', 'c.ID = a.KDDOKTER', 'left')
->join('m_pasien d', 'd.ID = a.IDXPASIEN', 'left')
->where(['a.IDXDAFTAR'=>$idx,'a.IDXPASIEN'=>$idp])->get()->getRowArray();

$qdiag = $db->query("select a.NOSPRI,a.TGLSPRI,a.DOKTERPJ,a.ICD_MASUK_1,a.ICD10_MASUK,a.KELAS_ASAL,b.KDDOKTER_HFIS from t_admission a 
left join v_alldokter b on a.DOKTERPJ=b.ID
where a.IDXDAFTAR='".$idx."' 
and a.STATUSID!=0 limit 1")->getRowArray();
$diag_awal = $qdiag ? $qdiag['ICD_MASUK_1'] : null;
$diag_awal_icd10 = $qdiag ?  trim(explode('-', $qdiag['ICD10_MASUK'])[0]) : null;
$kelas_asal = $qdiag ? $qdiag['KELAS_ASAL'] : null;
if ($kelas_asal==5) {
    $kelas_rawat = 3;
} else if ($kelas_asal==4) {
    $kelas_rawat = 2;
} else {
    $kelas_rawat = 1;
}
$nospri = $qdiag ? $qdiag['NOSPRI'] : null;
$tgl_spri = $qdiag ? $qdiag['TGLSPRI'] :  date('Y-m-d');
$kddokter_hfis = $qdiag ? $qdiag['KDDOKTER_HFIS'] : null;

$ppk_rujuk =  KODE_BPJS;

$rujuk_dari = ($data['KDPOLY'] == 14) ? '2' : '2';
$katarak = ($data['KATARAK_JKN'] == 1) ? '1' : '0';
// print_r($data);

$kunjungan_jkn = 0;
$flag_procedure = 0;
$asesmen_jkn = 0;
$tgl_surat = (date_empty_1970($data['TGL_KONTROL_JKN']) =='' ) ? date('Y-m-d') :$data['TGL_KONTROL_JKN'];


$save = $bpjs->save_sep(
// $save = array(
    $data['NOKARTU'],
    $data['TGLREG'],
    1, // jenis pelayanan -> {jenis pelayanan = 1. r.inap 2. r.jalan}
    $kelas_rawat,
    0, // naik kelas -> {ya = 1. tidak = 0}
    '', // kelas rawat naik -> {1. VVIP, 2. VIP, 3. Kelas 1, 4. Kelas 2, 5. Kelas 3, 6. ICCU, 7. ICU, 8. Diatas Kelas 1} 
    '', // pembiayaan kelas naik -> {1. Pribadi, 2. Pemberi Kerja, 3. Asuransi Kesehatan Tambahan. diisi jika naik kelas rawat}
    '', // pj kelas naik -> {Contoh: jika pembiayaan 1 maka penanggungJawab=Pribadi. diisi jika naik kelas rawat}
    $data['NOMR'],
    $rujuk_dari, // asal rujuk -> {asal rujukan ->1.Faskes 1, 2. Faskes 2(RS)}
    date_saveto_db($tgl_spri,1),
    $nospri,
    $ppk_rujuk,
    $data['CATATAN'],
    //trim(explode('-', $data['ICD_AWAL'])[0]),
    $diag_awal_icd10,
    $data['KODE_BPJS'],
    $data['EKSEKUTIF'], // eksekutif -> {poli eksekutif -> 0. Tidak 1.Ya}
    $data['COB'],
    $katarak, // katarak -> {katarak --> 0.Tidak 1.Ya}
    $data['JENIS_KLL'],
    $data['NOLP_KLL'],
    date_empty_1970($data['TGL_KLL']),
    $data['KETERANGAN_KLL'],
    $data['SUPLESI_KLL'],
    $data['NOSUPLESI_KLL'],
    $data['IDPROVINSI_KLL'],
    $data['IDKOTA_KLL'],
    $data['IDKECAMATAN_KLL'],
    '0', // tujuan kunjungan -> {"0": Normal, "1": Prosedur, "2": Konsul Dokter}
    '0', // flagprocedure -> {"0": Prosedur Tidak Berkelanjutan, "1": Prosedur dan Terapi Berkelanjutan}
    '', // kode penunjang
    '0', // assesment pelayanan -> {"1": Poli spesialis tidak tersedia pada hari sebelumnya, "2": Jam Poli telah berakhir pada hari sebelumnya, "3": Dokter Spesialis yang dimaksud tidak praktek pada hari sebelumnya, "4": Atas Instruksi RS ==> diisi jika tujuanKunj = "2" atau "0" (politujuan beda dengan poli rujukan dan hari beda),"5": Tujuan Kontrol,
    $nospri,
    $kddokter_hfis,
    $kddokter_hfis,
    $data['NOHP'], // no telp
    explode(' ', $data['UMUR'])[0]
);
// print_r(json_encode($data, JSON_PRETTY_PRINT));exit();
if($save['status'] == true) {

    $sep = $save['data']['sep']['noSep'];
    $update = $db->table('t_admission')->where(['IDXDAFTAR'=>$idx,'IDXPASIEN'=>$idp])->update(['NOSEP'=>$sep]);
    if($update == false) {
        echo '<h3><center>Gagal update sep</center></h3>';
    } else {
        echo '<h3><center>SEP berhasil dibuat</center></h3>';
        //return redirect()->to(base_url('bpjsvclaim/print_sep?sep=' . $sep.'&print=ok'));
         echo '<script>';
         echo 'window.open("' . base_url('bpjsvclaim/print_sep?sep=' . $sep.'&print=ok') . '", "_self");';
         echo '</script>';
       
    }
} else {
    echo '<h3><center>'. $save['message'] .'</center></h3>';
}
?>