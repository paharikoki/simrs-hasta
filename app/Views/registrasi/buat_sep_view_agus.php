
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
->select('a.*, b.KODE_BPJS, c.KODEDOKTER_HFIS')
->join('m_poly b', 'b.ID = a.KDPOLY', 'left')
->join('v_alldokter c', 'c.ID = a.DPJP', 'left')
->where(['a.IDXDAFTAR'=>$idx,'a.IDXPASIEN'=>$idp])->get()->getRowArray();

$save = $bpjs->save_sep(
    $data['NOKARTU'],
    $data['TGLREG'],
    $data[''], // jenis pelayanan -> {jenis pelayanan = 1. r.inap 2. r.jalan}
    $data['KELAS_RAWAT'],
    $data[''], // naik kelas -> {ya = 1. tidak = 0}
    $data[''], // kelas rawat naik -> {1. VVIP, 2. VIP, 3. Kelas 1, 4. Kelas 2, 5. Kelas 3, 6. ICCU, 7. ICU, 8. Diatas Kelas 1} 
    $data[''], // pembiayaan kelas naik -> {1. Pribadi, 2. Pemberi Kerja, 3. Asuransi Kesehatan Tambahan. diisi jika naik kelas rawat}
    $data[''], // pj kelas naik -> {Contoh: jika pembiayaan 1 maka penanggungJawab=Pribadi. diisi jika naik kelas rawat}
    $data['NOMR'],
    $data[''], // asal rujuk -> {asal rujukan ->1.Faskes 1, 2. Faskes 2(RS)}
    $data['TGLRUJUK'],
    $data['NORUJUK'],
    $data['KODE_PPK_RUJUK'],
    $data['CATATAN'],
    $data['ICD_AWAL'],
    $data['KODE_BPJS'],
    0, // eksekutif -> {poli eksekutif -> 0. Tidak 1.Ya}
    $data['COB'],
    0, // katarak -> {katarak --> 0.Tidak 1.Ya}
    $data['JENIS_KLL'],
    $data['NOLP_KLL'],
    $data['TGL_KLL'],
    $data['KETERANGAN_KLL'],
    $data['SUPLESI_KLL'],
    $data['NOSUPLESI_KLL'],
    $data['IDPROVINSI_KLL'],
    $data['IDKOTA_KLL'],
    $data['IDKECAMATAN_KLL'],
    $data[''], // tujuan kunjungan -> {"0": Normal, "1": Prosedur, "2": Konsul Dokter}
    $data[''], // flagprocedure -> {"0": Prosedur Tidak Berkelanjutan, "1": Prosedur dan Terapi Berkelanjutan}
    $data[''], // kode penunjang
    $data[''], // assesment pelayanan -> {"1": Poli spesialis tidak tersedia pada hari sebelumnya, "2": Jam Poli telah berakhir pada hari sebelumnya, "3": Dokter Spesialis yang dimaksud tidak praktek pada hari sebelumnya, "4": Atas Instruksi RS ==> diisi jika tujuanKunj = "2" atau "0" (politujuan beda dengan poli rujukan dan hari beda),"5": Tujuan Kontrol,
    $data['NO_KONTROL'],
    $data['KODEDOKTER_HFIS'],
    $data['KODEDOKTER_HFIS'],
    $data[''], // no tlp
    explode(' ', $data['UMUR'])[0]
);
if($save['status'] == true) {
    $sep = $save['data']['sep']['noSep'];
    $update = $db->table('t_pendaftaran')->where(['IDXDAFTAR'=>$idx,'IDXPASIEN'=>$idp])->update(['NO_SEP'=>$sep]);
    if($update == false) {
        echo '<h3><center>Gagal update sep</center></h3>';
    } else {
        if($print == 'ok') return redirect()->to(base_url('bpjsvclaim/print_sep?sep=' . $sep));
        else echo '<h3><center>SEP berhasil dibuat</center></h3>';
    }
} else {
    echo '<h3><center>'. $save['message'] .'</center></h3>';
}
?>