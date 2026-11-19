<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();
$koderm = '';

if (strlen($this->request->getGet('idx')) > 9 || !ctype_digit($this->request->getGet('idx')) || !ctype_digit($this->request->getGet('idp'))) {
    return redirect()->to(base_url('rawatinap'));
}

$idx = trim($this->request->getGet('idx'));
$idp = trim($this->request->getGet('idp'));
$qpx = $this->mranap->get_pasien_ranap_1($idx, $idp);
if ($qpx->getNumRows() < 1) {
    return redirect()->to(base_url('rawatinap'));
}

$rpx = $qpx->getResultArray();
$idxdaftar = $rpx[0]['IDXDAFTAR'];
$idxpasien = $rpx[0]['IDXPASIEN'];
$namapx = $rpx[0]['namapasien'];
$nomr = $rpx[0]['NOMR'];
$alamat = $rpx[0]['ALAMAT'];

$jenis_layanan = 4;
$qry2 = $this->db->query("SELECT * FROM t_terminal WHERE IDXPASIEN='".$idxpasien."' AND IDXDAFTAR='".$idxdaftar."' AND JENIS_RAWAT='".$jenis_layanan."' AND STATUSID='1' LIMIT 1");
$rdata2 = $qry2->getRowArray() ?: [];
$TGL_INPUT = $rdata2['TANGGAL'] ?? datenow();
$PETUGAS_MEDIS = $rdata2['PETUGAS_MEDIS'] ?? session()->get('idp');

$pengkajian = [
    ['1) Manajemen gejala dan respons pasien', 'KEADAAN_UMUM', ['Tidak ada gejala', 'Nyeri ringan', 'Nyeri sedang', 'Nyeri berat', 'Mual', 'Muntah', 'Sesak napas ringan', 'Sesak napas berat']],
    ['2) Faktor yang memperparah gejala fisik', 'PERFUSI', ['Kurang ventilasi', 'Suhu tidak mendukung', 'Infeksi aktif', 'Gangguan metabolik', 'Gangguan emosional pasien']],
    ['3) Orientasi spiritual pasien dan keluarga', 'POLA_NAFAS', ['Tidak diketahui', 'Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Lainnya', 'Tidak tergabung agama']],
    ['4) Keprihatinan spiritual pasien dan keluarga', 'KONDISI_LAIN', ['Aktif dalam kelompok agama', 'Tidak aktif dalam kelompok agama', 'Putus asa', 'Rasa bersalah', 'Ketakutan akan kematian', 'Keinginan rekonsiliasi', 'Tidak ada keluhan', 'Pasien tidak bisa diajak bicara']],
    ['5) Status psikososial pasien dan keluarga', 'ALAT_BANTU', ['Hubungan keluarga harmonis', 'Hubungan keluarga tidak harmonis', 'Tinggal dengan keluarga', 'Tinggal sendirian', 'Tempat tinggal layak', 'Tempat tinggal tidak layak', 'Ada dukungan emosional', 'Tidak ada dukungan emosional', 'Coping adaptif', 'Coping maladaptif']],
    ['6) Kebutuhan bantuan atau penundaan layanan', 'KONDISI_PSIKOLOGIS', ['Menerima penyakit', 'Menolak penyakit', 'Marah', 'Pasrah', 'Bantuan keuangan', 'Bantuan logistik', 'Penundaan pulang', 'Tidak perlu bantuan', 'Keluarga belum siap']],
    ['7) Kebutuhan alternatif atau tingkat layanan', 'PENERIMAAN_KONDISI', ['Konsul paliatif', 'Layanan psikologi', 'Pindah ke ruang intensif', 'Rujukan hospice']],
    ['8) Faktor risiko bagi yang ditinggalkan', 'PSIKOLOGIS_KELUARGA', ['Tidak ada perubahan', 'Gangguan emosi', 'Riwayat gangguan psikologis', 'Tidak ada dukungan sosial', 'Risiko duka patologis', 'Dukungan spiritual/sosial kuat']],
    ['9) Keterlibatan dalam pengambilan keputusan', 'HUBUNGAN_KELUARGA', ['Pasien sadar dan terlibat', 'Keluarga sebagai wakil', 'Tidak ada kesepakatan', 'Persetujuan tertulis', 'Belum dilakukan diskusi']],
];

if ($this->request->getGet('print') === 'ok') {
    $this->db->query("UPDATE t_terminal SET PRINT_COUNTER=PRINT_COUNTER+1, PRINT_BY='".session()->get('idp')."', PRINT_DATE='".datenow()."' WHERE IDXDAFTAR='".$idxdaftar."'");
}
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>
.page-header,.page-header-space{height:170px}.page-header{position:fixed;top:0;width:100%}.page{page-break-after:always}
@page{margin:7px 7px 7px 5px}@media print{thead{display:table-header-group}button{display:none}body{margin:0}}
.opt-wrap{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));column-gap:14px;row-gap:3px}
.opt{display:flex;align-items:flex-start;gap:4px;line-height:13px;font-size:10px}
.opt .box{flex:0 0 10px;display:inline-block;width:10px;height:10px;border:1px solid #000;text-align:center;line-height:10px;font-size:9px;margin-top:1px}
.opt .lbl{display:block}
table.checklist td.label{vertical-align:top;width:30%;padding:6px 8px}
table.checklist td.opsi{padding:6px 8px;vertical-align:top}
</style>
<?php if ($this->request->getGet('print') === 'ok') : ?>
<script>
function Tutup(){window.print();setTimeout(function(){self.close();},1000000);}
</script>
<body onload="Tutup()">
<?php else : ?>
<body>
<?php endif; ?>
<div class="page-header">
<?php include APPPATH.'Views/inc.header_label.php'; ?>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
<tr><td align="right"><?=$koderm?> &nbsp;&nbsp;</td></tr>
<tr><td align="center"><span class="font14"><strong><u>FORM AKHIR KEHIDUPAN</u></strong></span></td></tr>
</table>
<p>&nbsp;</p>
</div>
<table width="100%">
<thead><tr><td><div class="page-header-space"></div></td></tr></thead>
<tbody><tr><td><div class="page">
<table width="100%" border="1" cellpadding="4" cellspacing="0" class="font11">
<tr>
<td width="15%">Tanggal</td><td width="35%"><?=dateformatindo($TGL_INPUT)?></td>
<td width="15%">Pupil</td><td width="35%"><?=esc(str_replace('#', ', ', (string) ($rdata2['PUPIL'] ?? '')))?></td>
</tr>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" class="font11">
<tr>
<td width="15%">Tanda-tanda Vital</td>
<td><table width="100%">
<tr>
<td width="15%">Tekanan Darah</td><td width="30%"><?=esc($rdata2['TENSI'] ?? '')?> / <?=esc($rdata2['TENSI_DIASTOLE'] ?? '')?> mmHg</td>
<td width="15%">Nadi</td><td width="30%"><?=esc($rdata2['NADI'] ?? '')?> x/menit <?=($rdata2['NADI_NOTE'] ?? '') === '1' ? 'Reguler' : (($rdata2['NADI_NOTE'] ?? '') === '0' ? 'Ireguler' : '')?></td>
</tr>
<tr>
<td>RR</td><td><?=esc($rdata2['RR'] ?? '')?> x/menit</td>
<td>Suhu</td><td><?=esc($rdata2['SUHU'] ?? '')?> &deg;C</td>
</tr>
<tr>
<td>SpO2</td><td><?=esc($rdata2['SPO2'] ?? '')?> %</td>
<td></td><td></td>
</tr>
</table></td>
</tr>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" class="font11 checklist">
<thead>
<tr class="bg-teal"><th colspan="2">TABEL PENGKAJIAN MENJELANG AKHIR KEHIDUPAN</th></tr>
<tr><th width="30%">Aspek Pengkajian</th><th>Pilihan (Checklist)</th></tr>
</thead>
<tbody>
<?php foreach ($pengkajian as [$label, $field, $options]) :
    $selected = array_filter(array_map('trim', explode('|', (string) ($rdata2[$field] ?? ''))));
?>
<tr>
<td class="label"><?=esc($label)?></td>
<td class="opsi"><div class="opt-wrap"><?php foreach ($options as $option) : ?><span class="opt"><span class="box"><?=in_array($option, $selected, true) ? '&#10003;' : ''?></span><span class="lbl"><?=esc($option)?></span></span><?php endforeach; ?></div></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" class="font11">
<tr>
<td width="15%">Nama Staf</td><td width="35%"><?=esc($this->simrs->get_nama_karyawan($PETUGAS_MEDIS))?></td>
<td width="15%">Profesi</td><td width="35%"><?=esc($rdata2['RENCANA_TINDAKAN'] ?? '')?></td>
</tr>
</table>
<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
<tr>
<td align="center">ID PASIEN<br><img alt="<?=esc($idxpasien)?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&amp;size=50&amp;text=<?=esc($idxpasien)?>" width="150"></td>
<td width="30%" align="center">Kepanjen, <?=date('d-m-Y')?><br>Staf yang Mengkaji,<br><?=$this->simrs->dsp_ttd_large($PETUGAS_MEDIS)?><br><?=esc($this->simrs->get_nama_karyawan($PETUGAS_MEDIS))?></td>
</tr>
</table>
<br><div class="font9"><em>dicetak oleh: <?=esc(session()->get('nama'))?> tgl. <?=datenow()?></em></div>
</div></td></tr></tbody>
</table>
</body>
</html>
