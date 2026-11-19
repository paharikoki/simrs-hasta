<?php
use App\Models\Mranap;
use App\Libraries\Lsimrs;

$this->request = \Config\Services::request();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();

$ida = trim((string) $this->request->getPost('ida'));
if (!ctype_digit($ida)) {
    return redirect()->to(base_url('rawatinap'));
}

$qpasien = $this->mranap->get_pasien_ranap($ida);
if ($qpasien->getNumRows() === 0) {
    return redirect()->to(base_url('rawatinap'));
}

$pasien = $qpasien->getRowArray();
$tanggal = static function ($value) {
    $waktu = strtotime((string) $value);
    return $waktu ? dateformatindo(date('Y-m-d', $waktu), 2) : '-';
};

$idxpasien = $pasien['IDXPASIEN'];
$idxdaftar = $pasien['IDXDAFTAR'];
$nama = html_decode($pasien['namapasien']);
$jenisKelamin = get_jenis_kelamin($pasien['JENISKELAMIN']);
$alamat = html_decode($pasien['ALAMAT']);
$pekerjaanId = trim((string) $pasien['PEKERJAAN']);
if (!empty($pekerjaanId) && $pekerjaanId !== '-') {
    $db = db_connect();
    $pekerjaanData = $db->table('m_pekerjaan')->where('ID', $pekerjaanId)->get()->getRowArray();
    $pekerjaan = $pekerjaanData['PEKERJAAN'] ?? '-';
} else {
    $pekerjaan = '-';
}
$tglTindakan = $tanggal($this->request->getPost('tgl_tindakan'));
$tglMulai = $tanggal($this->request->getPost('tgl_mulai'));
$tglSelesai = $tanggal($this->request->getPost('tgl_selesai'));
$lamaRawat = max(1, (int) $this->request->getPost('lama_rawat'));
$dokterId = trim((string) $this->request->getPost('dokter'));
$namaDokter = $dokterId !== '' ? $this->simrs->get_nama_karyawan($dokterId) : '';
$tanggalSurat = dateformatindo(date('Y-m-d'), 2);
$simrsLib = $this->simrs;

$surat = static function () use ($nama, $jenisKelamin, $alamat, $pekerjaan, $tglTindakan, $tglMulai, $tglSelesai, $lamaRawat, $namaDokter, $tanggalSurat, $dokterId, $simrsLib, $idxpasien, $idxdaftar) {
?>
  <article class="surat">
    <?php include APPPATH.'Views/headprint_nolabel_view.php'; ?>
    <h1>SURAT KETERANGAN RAWAT INAP</h1>
    <p>Saya yang bertanda tangan di bawah ini, menerangkan:</p>
    <table class="identitas">
      <tr><td>Nama</td><td>: <?= esc($nama) ?></td></tr>
      <tr><td>Jenis Kelamin</td><td>: <?= esc($jenisKelamin) ?></td></tr>
      <tr><td>Alamat</td><td>: <?= esc($alamat) ?></td></tr>
      <tr><td>Pekerjaan</td><td>: <?= esc($pekerjaan) ?></td></tr>
    </table>
    <p class="isi">Bahwa yang bersangkutan di atas telah menjalani perawatan pada tanggal <strong><?= esc($tglMulai) ?></strong> dan membutuhkan rawatan inap selama <strong><?= $lamaRawat ?> hari</strong>, sejak tanggal <strong><?= esc($tglMulai) ?></strong> s.d. <strong><?= esc($tglSelesai) ?></strong>.</p>
    <p>Demikian surat keterangan ini saya buat untuk dapat dipergunakan sebagaimana mestinya.</p>
    <div class="ttd-container">
      <div class="ttd-barcode">
        <p>ID PASIEN</p>
        <img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150" height="100"/>
      </div>
      <div class="ttd-dokter">
        <p>Kepanjen, <?= esc($tanggalSurat) ?></p>
        <p>Dokter Pemeriksa</p>
        <span class="signature-space"><?=$simrsLib->dsp_ttd_large($dokterId)?></span>
        <p><strong><u><?= esc($namaDokter) ?></u></strong></p>
      </div>
    </div>
  </article>
<?php
};
$qcek = $this->db->query("select * from t_skd_ketranap where IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' limit 1");
$rcek = $qcek->getRowArray();
if ($qcek->getNumRows()==0) {
    $data_ins = array(
        'IDXDAFTAR' => $idxdaftar,
        'IDXPASIEN' => $idxpasien,
        'CREATED_DATE' => datenow(),
        'CREATED_BY' => session()->get('idp'),
        'PRINT_COUNTER' => 1,
        'PRINT_DATE' => datenow(),
        'PRINT_BY' => session()->get('idp')
        );
    $this->db->table('t_skd_ketranap')->insert($data_ins);
    
   
} else {
      $data_ins = array(
        'MOD_DATE' => datenow(),
        'MOD_BY' => session()->get('idp'),
        'PRINT_COUNTER' => $rcek['PRINT_COUNTER'] + 1,
        'PRINT_DATE' => datenow(),
        'PRINT_BY' => session()->get('idp')
        );
    $this->db->table('t_skd_ketranap')->where('ID', $rcek['ID'])->update($data_ins);
}


?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Surat Keterangan Rawat Inap</title>
  <style>
    /* Ukuran kertas mengikuti pilihan printer: A4 maupun F4. */
    @page { size: auto; margin: 0; }
    * { box-sizing: border-box; }
    html,body { margin: 0 !important; padding: 0 !important;  color: #000; font-family: Arial, sans-serif; font-size: 10pt; }
    .surat { height: 145mm; padding: 12mm 13mm 5mm; overflow: hidden; page-break-after: always; }
    .surat:last-child { page-break-after: auto; }
    h1 { font-size: 12pt; text-align: center; text-decoration: underline; margin: 3mm 0 2mm; }
    p { margin: 0 0 3.2mm; line-height: 1.35; }
    .identitas { width: 100%; border-collapse: collapse; margin: 0 0 3.5mm 8mm; }
    .identitas td { padding: 1mm 0; vertical-align: top; }
    .identitas td:first-child { width: 35mm; }
    .isi { text-align: justify; text-indent: 8mm; }
    .ttd-container { display: flex; justify-content: space-between; align-items: flex-start; margin-top: 3mm; }
    .ttd-barcode { text-align: center; width: 45%; }
    .ttd-dokter { text-align: center; width: 45%; }
    .signature-space { display: block; height: 18mm; overflow: hidden; }
    .signature-space img { display: block; max-width: 100px; max-height: 18mm; width: auto; height: auto; object-fit: contain; margin: 0 auto; }
    .ruang-ttd { height: 10mm; }
    @media screen { body { background: #e9ecef; padding: 8mm; } .surat { width: 210mm; margin: 0 auto 6mm; background: #fff; box-shadow: 0 0 3mm rgba(0,0,0,.18); } }
    @media print { body { background: #fff; padding: 0; } }
  </style>
</head>
<body onload="window.print()">
  <?php $surat(); ?>
</body>
</html>
