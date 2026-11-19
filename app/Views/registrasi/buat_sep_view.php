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

$rujuk_dari = ($data['KDRUJUK'] == 4) ? '2' : '1';
$katarak = ($data['KATARAK_JKN'] == 1) ? '1' : '0';
// if (trim($data['NORUJUK'])==''){
//    $kunjungan_jkn = '0';
// } else {
   $kunjungan_jkn = (trim($data['KUNJUNGAN_JKN']) =='' ) ? '0' : $data['KUNJUNGAN_JKN'];
// }

$flag_procedure = (trim($data['PROCEDURE_JKN']) =='' ) ? '' : trim($data['PROCEDURE_JKN']);
$asesmen_jkn = (trim($data['ASESMEN_JKN']) =='' ) ? '' : trim($data['ASESMEN_JKN']);
$tgl_surat = (date_empty_1970($data['TGL_KONTROL_JKN']) =='' ) ? date('Y-m-d') :$data['TGL_KONTROL_JKN'];
//  print_r($data);
// exit();



$save = $bpjs->save_sep(
// $save = array(
    @$data['NOKARTU'],
    @$data['TGLREG'],
    '2', // jenis pelayanan -> {jenis pelayanan = 1. r.inap 2. r.jalan}
    '3',
    '0', // naik kelas -> {ya = 1. tidak = 0}
    '', // kelas rawat naik -> {1. VVIP, 2. VIP, 3. Kelas 1, 4. Kelas 2, 5. Kelas 3, 6. ICCU, 7. ICU, 8. Diatas Kelas 1} 
    '', // pembiayaan kelas naik -> {1. Pribadi, 2. Pemberi Kerja, 3. Asuransi Kesehatan Tambahan. diisi jika naik kelas rawat}
    '', // pj kelas naik -> {Contoh: jika pembiayaan 1 maka penanggungJawab=Pribadi. diisi jika naik kelas rawat}
    @$data['NOMR'],
    @$rujuk_dari, // asal rujuk -> {asal rujukan ->1.Faskes 1, 2. Faskes 2(RS)}
    date_empty_1970(date_saveto_db($data['TGLRUJUK'],1)),
    @$data['NORUJUK'],
    @$data['KODE_PPK_RUJUK'],
    $data['CATATAN'],
    trim(explode('-', $data['ICD_AWAL'])[0]),
    $data['KODE_BPJS'],
    $data['EKSEKUTIF'], // eksekutif -> {poli eksekutif -> 0. Tidak 1.Ya}
    $data['COB'],
    $katarak, // katarak -> {katarak --> 0.Tidak 1.Ya}
    $data['JENIS_KLL'],
    $data['NOLP_KLL'],
    '',
    $data['KETERANGAN_KLL'],
    $data['SUPLESI_KLL'],
    $data['NOSUPLESI_KLL'],
    $data['IDPROVINSI_KLL'],
    $data['IDKOTA_KLL'],
    $data['IDKECAMATAN_KLL'],
    $kunjungan_jkn , // tujuan kunjungan -> {"0": Normal, "1": Prosedur, "2": Konsul Dokter}
    @$flag_procedure, // flagprocedure -> {"0": Prosedur Tidak Berkelanjutan, "1": Prosedur dan Terapi Berkelanjutan}
    '', // kode penunjang
    @$asesmen_jkn, // assesment pelayanan -> {"1": Poli spesialis tidak tersedia pada hari sebelumnya, "2": Jam Poli telah berakhir pada hari sebelumnya, "3": Dokter Spesialis yang dimaksud tidak praktek pada hari sebelumnya, "4": Atas Instruksi RS ==> diisi jika tujuanKunj = "2" atau "0" (politujuan beda dengan poli rujukan dan hari beda),"5": Tujuan Kontrol,
    $data['NO_KONTROL'],
    $data['KDDOKTER_HFIS'],
    $data['KDDOKTER_HFIS'],
    $data['NOHP'], // no tlp
    explode(' ', $data['UMUR'])[0]
);
// print_r (json_encode($save));
// exit();
if($save['status'] == true) {
    $sep = $save['data']['sep']['noSep'];
    $update = $db->table('t_pendaftaran')->where(['IDXDAFTAR'=>$idx,'IDXPASIEN'=>$idp])->update(['NO_SEP'=>$sep]);
    if($update) {
         echo '<h3><center>SEP berhasil dibuat</center></h3>';
        echo '<script>';
         echo 'window.open("' . base_url('bpjsvclaim/print_sep?sep=' . $sep.'&print=ok') . '", "_self");';
         echo '</script>';
        //return redirect()->to(base_url('bpjsvclaim/print_sep?sep=' . $sep));
       
    } else {
         echo '<h3><center>Gagal update sep</center></h3>';
    }
} else {
    echo '<h3><center>'. $save['message'] .'</center></h3>';
}
?>