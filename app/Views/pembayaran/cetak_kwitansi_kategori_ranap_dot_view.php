<?php 
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();

$idp = trim($this->request->getGet('idp'));
$norawat = trim($this->request->getGet('norawat'));

$q_pasien = $this->mranap->get_pasien_ranap_2($idp,$norawat);
foreach ($q_pasien->getResultArray() as $rpx);
$ida = $rpx['ID_ADMISSION'];
$idxdaftar = $rpx['IDXDAFTAR'];
$idxpasien =  $rpx['IDXPASIEN'];
$namapx = $rpx['namapasien'];
$title = $rpx['TITLE'];
$norawat = $rpx['NORAWAT'];
$nomr= $rpx['NOMR'];
$umur_th = $rpx['UMUR'];
$kdpoly = $idkamar  = $rpx['IDRUANG'];
$dpjp =  $rpx['DOKTERPJ'];
$namakamar =  $rpx['namakamar'];
$nott = $rpx['NOTT'];
$kelaskamar = $rpx['kelaskamar'];
$idcarabayar = $kdcarabayar = $rpx['KDCARABAYAR'];
$carabayar =  $rpx['carabayar'];
$nokartu = $rpx['NOKARTU'];
$tgl_masukrs_awal = $rpx['TGL_MASUKRS_AWAL'];
$tgl_masukrs = $rpx['TGL_MASUKRS'];
$tgl_keluarrs = $rpx['TGL_KELUARRS'];
$alamat = $rpx['ALAMAT'];

$output='';
$rs_cek = $this->mreg->qbillrajal_status($idp,$norawat,'LUNAS');

$output.='<html>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<style type="text/css">
@font-face {
  font-family: "kitfont";
  src: url("'.STATIC_PATH.'fonts/DotMatrixBold.ttf");
} 

body {
  font-family: kitfont, monospace;
  font-size: 13px;
}
.font16 { font-family:kitfont; font-size:16px; color:#000000; }
.font14 { font-family:kitfont; font-size:14px; color:#000000; }
.font12 { font-family:kitfont; font-size:13px; color:#000000; }
.font11 { font-family:kitfont; font-size:11px; color:#000000; }
.font10 { font-family:kitfont; font-size:10px; color:#000000; }
table {
    border-collapse: collapse;
}
.border_bottom { border-bottom:1px solid #000; }
@page {
    margin-top: 10px;
	margin-left: 7px;
	margin-right: 7px;
	margin-bottom: 10px;
}
</style>';

$output.='<script type="text/javascript">
var lama = 100000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}
</script>
<body OnLoad="Tutup()">';

$output.='<page size="A4">';
$output.='<table width="100%" border="0" class="font12" cellpadding="1" cellspacing="0">
<tr>
<td width="15%" align="center" valign="top"><img src="'.UPLOAD_URL.'images/logo/'.LOGO_BESAR.'" height="50"></td>
<td align="left" valign="top" class="font12">
<strong>'.METATITLE.'</strong><br>
'.CONTACT_ADDRESS.'<br>Telp. '.CONTACT_PHONE.'
</td>
</tr>
</table>
<hr noshade color="#000">';

$output.='<p class="font14" align="center"><strong><u>KWITANSI PEMBAYARAN RAWAT INAP</u></strong></p>';

$no_kartu = ($idcarabayar=='2') ? ' ('.$nokartu.')' : '';

$output.='<table width="100%" border="0" cellspacing="0" cellpadding="1" class="font11">
<tbody>
<tr>
<td width="15%">No. RM</td>
<td width="35%">: '.$nomr.'</td>
<td width="15%">No. Rawat</td>
<td width="35%">: '.$norawat.'</td>
</tr>
<tr>
<td>Nama Pasien</td>
<td>: '.$title.' '.html_decode($namapx).'</td>
<td>Ruang/TT</td>
<td>: '.$namakamar.' / '.$nott.'</td>
</tr>
<tr>
<td>Cara Bayar</td>
<td>: '.$carabayar.' '.$no_kartu.'</td>
<td>DPJP</td>
<td>: '.$this->simrs->get_nama_karyawan($dpjp).'</td>
</tr>
<tr>
<td>Tgl Masuk</td>
<td>: '.dateformatindo($tgl_masukrs_awal).'</td>
<td>Tgl Keluar</td>
<td>: '.date_empty_1970(dateformatindo($tgl_keluarrs)).'</td>
</tr>
</tbody>
</table><br>';

// Inisialisasi total
$subtotal = 0; $total_bayar=0;$total_deposit=0;
$total_rajal = 0; $total_lab = 0; $total_rad = 0; $total_pa = 0;
$total_operasi = 0; $total_nonoperasi = 0;
$total_akomodasi = 0; $total_visite = 0; $total_lain = 0;
$total_keringanan_rajal = 0; $total_keringanan_lab = 0; $total_keringanan_rad = 0; $total_keringanan_pa = 0;
$total_keringanan_operasi = 0; $total_keringanan_nonoperasi = 0;
$total_keringanan_akomodasi = 0; $total_keringanan_visite = 0; $total_keringanan_lain = 0;
$i=1;

/* ============ 1. RAWAT JALAN (total saja) ============ */
$rs = $this->mreg->qbillrajal_1($idxpasien,$norawat);
if ($rs->getNumRows() > 0 ) {
foreach ($rs->getResultArray() as $row) {
$total_rajal += $row['harga']*$row['QTY'];
$total_keringanan_rajal += $row['KERINGANAN'];
}
$total_bayar_rj = $total_rajal - $total_keringanan_rajal;

$output.='<div class="font12"><strong>1. RAWAT JALAN</strong></div>';
$output.='<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="55%">Jasa/Tindakan</th>
<th width="15%">Tarif</th>
<th width="8%">Qty</th>
<th width="17%">Subtotal</th>
</tr>
</thead> 
<tbody>
<tr>
<td>1</td>
<td>Biaya Rawat Jalan</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td align="right">'.numformat($total_bayar_rj).'</td>
</tr>
</tbody>
</table><br>';
}

/* ============ 2. PENUNJANG MEDIK (Lab, Rad, PA) ============ */
$output.='<div class="font12"><strong>2. PENUNJANG MEDIK</strong></div>';

/* 2a. Laboratorium */
$rs = $this->mreg->qbillranap_by_group($idxpasien,$norawat,'15,35');
if ($rs->getNumRows() > 0 ) :
$i=1;
$output.='<div class="font11">a. LABORATORIUM</div>
<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="55%">Jasa/Tindakan</th>
<th width="15%">Tarif</th>
<th width="8%">Qty</th>
<th width="17%">Subtotal</th>
</tr>
</thead> 
<tbody>';
foreach ($rs->getResultArray() as $row) {
$sub = $row['harga']*$row['QTY'];
$total_lab += $sub;
$total_keringanan_lab += $row['KERINGANAN'];
$output.='<tr>
<td>'.$i.'</td>
<td>'.$row['nama_jasa'].'</td>
<td align="right">'.numformat($row['harga']).'</td>
<td align="center">'.$row['QTY'].'</td>
<td align="right">'.numformat($sub).'</td>
</tr>';
$i++; 
}
$output.='<tr>
<td colspan="4" align="right"><strong>Sub Total Lab</strong></td>
<td align="right"><strong>'.numformat($total_lab).'</strong></td>
</tr>
</tbody>
</table><br>';
endif;

/* 2b. Radiologi */
$rs = $this->mreg->qbillranap_by_group_1($idxpasien,$norawat,'19,20,21,37');
if ($rs->getNumRows() > 0 ) :
$i=1;
$output.='<div class="font11">b. RADIOLOGI</div>
<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="55%">Jasa/Tindakan</th>
<th width="15%">Tarif</th>
<th width="8%">Qty</th>
<th width="17%">Subtotal</th>
</tr>
</thead> 
<tbody>';
foreach ($rs->getResultArray() as $row) {
$sub = $row['harga']*$row['QTY'];
$total_rad += $sub;
$total_keringanan_rad += $row['KERINGANAN'];
$output.='<tr>
<td>'.$i.'</td>
<td>'.$row['nama_jasa'].'</td>
<td align="right">'.numformat($row['harga']).'</td>
<td align="center">'.$row['QTY'].'</td>
<td align="right">'.numformat($sub).'</td>
</tr>';
$i++; 
}
$output.='<tr>
<td colspan="4" align="right"><strong>Sub Total Radiologi</strong></td>
<td align="right"><strong>'.numformat($total_rad).'</strong></td>
</tr>
</tbody>
</table><br>';
endif;

/* 2c. Patologi Anatomi */
$rs = $this->mreg->qbillranap_by_group($idxpasien,$norawat,'34,36');
if ($rs->getNumRows() > 0 ) :
$i=1;
$output.='<div class="font11">c. PATOLOGI ANATOMI (PA)</div>
<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="55%">Jasa/Tindakan</th>
<th width="15%">Tarif</th>
<th width="8%">Qty</th>
<th width="17%">Subtotal</th>
</tr>
</thead> 
<tbody>';
foreach ($rs->getResultArray() as $row) {
$sub = $row['harga']*$row['QTY'];
$total_pa += $sub;
$total_keringanan_pa += $row['KERINGANAN'];
$output.='<tr>
<td>'.$i.'</td>
<td>'.$row['nama_jasa'].'</td>
<td align="right">'.numformat($row['harga']).'</td>
<td align="center">'.$row['QTY'].'</td>
<td align="right">'.numformat($sub).'</td>
</tr>';
$i++; 
}
$output.='<tr>
<td colspan="4" align="right"><strong>Sub Total PA</strong></td>
<td align="right"><strong>'.numformat($total_pa).'</strong></td>
</tr>
</tbody>
</table><br>';
endif;

/* ============ 3. TINDAKAN (Operasi, Non Operasi) ============ */
/* 3a. Tindakan Operasi */
$rs = $this->mreg->qbillranap_by_group($idxpasien,$norawat,10);
foreach ($rs->getResultArray() as $row) {
$total_operasi += $row['harga']*$row['QTY'];
$total_keringanan_operasi += $row['KERINGANAN'];
}

/* 3b. Tindakan Non Operasi */
$rs = $this->mreg->qbillranap_by_group($idxpasien,$norawat,11);
foreach ($rs->getResultArray() as $row) {
$total_nonoperasi += $row['harga']*$row['QTY'];
$total_keringanan_nonoperasi += $row['KERINGANAN'];
}

if ($total_operasi > 0 || $total_nonoperasi > 0) :
$output.='<div class="font12"><strong>3. TINDAKAN</strong></div>';
$output.='<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="70%">Jasa/Tindakan</th>
<th width="25%">Subtotal</th>
</tr>
</thead> 
<tbody>';
$no_tindakan = 1;
if ($total_operasi > 0) {
$output.='<tr>
<td>'.$no_tindakan.'</td>
<td>Tindakan Operasi</td>
<td align="right">'.numformat($total_operasi).'</td>
</tr>';
$no_tindakan++;
}
if ($total_nonoperasi > 0) {
$output.='<tr>
<td>'.$no_tindakan.'</td>
<td>Tindakan Non Operasi</td>
<td align="right">'.numformat($total_nonoperasi).'</td>
</tr>';
}
$output.='</tbody>
</table><br>';
endif;

/* ============ 4. AKOMODASI RAWAT INAP ============ */
$rs = $this->mreg->qbillranap_akomodasi($idxpasien,$norawat);
if ($rs->getNumRows() > 0 ) :
$i=1;
$output.='<div class="font12"><strong>4. AKOMODASI RAWAT INAP</strong></div>
<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="45%">Jasa/Tindakan</th>
<th width="15%">Tarif</th>
<th width="13%">Lama</th>
<th width="22%">Subtotal</th>
</tr>
</thead> 
<tbody>';

// Group akomodasi by tarif+harga
$akomodasi_group = [];
foreach ($rs->getResultArray() as $row) {
if ($row['IDRUANG']=='10') continue;
$total_deposit = $row['DEPOSIT'];	 
$qhis = $this->mranap->get_hisranap($row['IDHISRANAP']);
$rhis = $qhis->getResultArray();

if (@$rhis[0]['TGL_KELUARRS']!='' && @$rhis[0]['TGL_KELUARRS']!='0000-00-00 00:00:00' ) {
    $tgl_keluar1 = $rhis[0]['TGL_KELUARRS']; 
} else {
    $tgl_keluar1 = date('Y-m-d H:i:s');
}

if ($rs->getNumRows()==$i) {
$jml_hari = $this->simrs->jmlhari($rhis[0]['TGL_MASUKRS'],$tgl_keluar1,$rhis[0]['KDCARABAYAR']);
} else {
$a = datediff_getday(@$rhis[0]['TGL_MASUKRS'], $tgl_keluar1);
$jml_hari = ($a<1)?1:$a;
}

$key = $row['IDTARIF'].'_'.$row['harga'];
if (!isset($akomodasi_group[$key])) {
$akomodasi_group[$key] = [
'nama' => $row['nama_jasa'].' ('.$row['nmruang'].')',
'harga' => $row['harga'],
'hari' => 0,
'keringanan' => 0
];
}
$akomodasi_group[$key]['hari'] += $jml_hari;
$akomodasi_group[$key]['keringanan'] += $row['KERINGANAN'];
$i++; 
}

$i=1;
foreach ($akomodasi_group as $ak) {
$sub = $ak['harga']*$ak['hari'];
$total_akomodasi += $sub;
$total_keringanan_akomodasi += $ak['keringanan'];

$output.='<tr>
<td>'.$i.'</td>
<td>'.$ak['nama'].'</td>
<td align="right">'.numformat($ak['harga']).'</td>
<td align="center">'.$ak['hari'].' hr</td>
<td align="right">'.numformat($sub).'</td>
</tr>';
$i++; 
}
$output.='<tr>
<td colspan="4" align="right"><strong>Total Akomodasi</strong></td>
<td align="right"><strong>'.numformat($total_akomodasi).'</strong></td>
</tr>
</tbody>
</table><br>';
endif;

/* ============ 5. VISITE DOKTER ============ */
$rs = $this->mreg->qbillranap_by_group($idxpasien,$norawat,28);
if ($rs->getNumRows() > 0 ) :
$i=1;
$output.='<div class="font12"><strong>5. VISITE DOKTER</strong></div>
<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="55%">Jasa/Tindakan</th>
<th width="15%">Tarif</th>
<th width="8%">Qty</th>
<th width="17%">Subtotal</th>
</tr>
</thead> 
<tbody>';
foreach ($rs->getResultArray() as $row) {
$sub = $row['harga']*$row['QTY'];
$total_visite += $sub;
$total_keringanan_visite += $row['KERINGANAN'];
$dokter = (!empty($row['KDDOKTER']) AND $row['KDDOKTER']!='') ? $this->simrs->get_nama_karyawan($row['KDDOKTER']) : $this->simrs->get_nama_karyawan($row['CREATED_BY']);
$output.='<tr>
<td>'.$i.'</td>
<td>'.$row['nama_jasa'].' ('.$dokter.')</td>
<td align="right">'.numformat($row['harga']).'</td>
<td align="center">'.$row['QTY'].'</td>
<td align="right">'.numformat($sub).'</td>
</tr>';
$i++; 
}
$output.='<tr>
<td colspan="4" align="right"><strong>Total Visite</strong></td>
<td align="right"><strong>'.numformat($total_visite).'</strong></td>
</tr>
</tbody>
</table><br>';
endif; 

/* ============ 5. ADMINISTRASI RI/RJ ============ */
$rs = $this->mreg->qbillranap_by_group_1($idxpasien,$norawat,'2,3');
if ($rs->getNumRows() > 0 ) :
$i=1;
$total_administrasi = 0;
$total_keringanan_administrasi = 0;
$output.='<div class="font12"><strong>5. ADMINISTRASI RI/RJ</strong></div>
<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="55%">Jasa/Tindakan</th>
<th width="15%">Tarif</th>
<th width="8%">Qty</th>
<th width="17%">Subtotal</th>
</tr>
</thead> 
<tbody>';
foreach ($rs->getResultArray() as $row) {
$sub = $row['harga']*$row['QTY'];
$total_administrasi += $sub;
$total_keringanan_administrasi += $row['KERINGANAN'];
$output.='<tr>
<td>'.$i.'</td>
<td>'.$row['nama_jasa'].'</td>
<td align="right">'.numformat($row['harga']).'</td>
<td align="center">'.$row['QTY'].'</td>
<td align="right">'.numformat($sub).'</td>
</tr>';
$i++; 
}
$output.='<tr>
<td colspan="4" align="right"><strong>Total Administrasi</strong></td>
<td align="right"><strong>'.numformat($total_administrasi).'</strong></td>
</tr>
</tbody>
</table><br>';
endif;

/* ============ 6. FARMASI (OBAT) ============ */
$total_obat =0; $total_retur =0;
$rs = $this->mreg->qobat_apotik_1($idxpasien,$idxdaftar);
if ($rs->getNumRows() > 0 ) {
$i=1;
$output.='<div class="font12"><strong>6. FARMASI (OBAT)</strong></div>';
$output.='<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="70%">Kategori</th>
<th width="30%">Subtotal</th>
</tr>
</thead>
<tbody>';

// 6.1 Depo IKO
$q_iko = $this->db->query("SELECT SUM(TOTAL-TOTAL_RETUR) as total FROM esirs_rshasta_farmasi.t_billing_obat 
WHERE IDXPASIEN='".$idxpasien."' AND NORAWAT='".$norawat."' AND IDDEPO=8 AND ISOBAT=1 AND STATUS!='retur'");
$total_iko = $q_iko->getRow()->total ?? 0;
if ($total_iko > 0) {
$output.='<tr><td>'.$i.'</td><td>Obat Depo IKO</td><td align="right">'.numformat($total_iko).'</td></tr>';
$i++;
}

// 6.2 Alkes
$q_alkes = $this->db->query("SELECT SUM(a.TOTAL) as total FROM esirs_rshasta_farmasi.t_billing_obat a
WHERE a.IDXPASIEN='".$idxpasien."' AND a.NORAWAT='".$norawat."' AND a.TOTAL_ALKES > 0 AND a.STATUS!='retur'");
$total_alkes_farmasi = $q_alkes->getRow()->total ?? 0;
if ($total_alkes_farmasi > 0) {
$output.='<tr><td>'.$i.'</td><td>Alkes</td><td align="right">'.numformat($total_alkes_farmasi).'</td></tr>';
$i++;
}

// 6.3 Resep
$q_resep = $this->db->query("SELECT SUM(TOTAL-TOTAL_RETUR) as total FROM esirs_rshasta_farmasi.t_billing_obat 
WHERE IDXPASIEN='".$idxpasien."' AND NORAWAT='".$norawat."' AND NORESEP IS NOT NULL AND NORESEP!='' AND ISOBAT=1 AND STATUS!='retur'");
$total_resep = $q_resep->getRow()->total ?? 0;
if ($total_resep > 0) {
$output.='<tr><td>'.$i.'</td><td>Obat Resep</td><td align="right">'.numformat($total_resep).'</td></tr>';
$i++;
}

// 6.4 Injeksi
$q_injeksi = $this->db->query("SELECT SUM(d.TOTAL) as total 
FROM esirs_rshasta_farmasi.t_billing_obat_detail d
JOIN esirs_rshasta_farmasi.t_billing_obat b ON d.ID_BILLING_OBAT=b.ID
JOIN esirs_rshasta_farmasi.f_obat o ON d.ID_OBAT=o.ID
WHERE b.IDXPASIEN='".$idxpasien."' AND b.NORAWAT='".$norawat."' AND o.IDBENTUK=3 AND b.STATUS!='retur'");
$total_injeksi = $q_injeksi->getRow()->total ?? 0;
if ($total_injeksi > 0) {
$output.='<tr><td>'.$i.'</td><td>Obat Injeksi</td><td align="right">'.numformat($total_injeksi).'</td></tr>';
$i++;
}

// 6.5 Obat Lainnya (sisa)
foreach ($rs->getResultArray() as $rnota ) {
$total_obat += $rnota['TOTAL'];
$total_retur += $rnota['TOTAL_RETUR'];
}
$total_obat_lain = $total_obat - $total_iko - $total_resep - $total_injeksi;
if ($total_obat_lain > 0) {
$output.='<tr><td>'.$i.'</td><td>Obat Lainnya</td><td align="right">'.numformat($total_obat_lain).'</td></tr>';
$i++;
}

$output.='<tr>
<td colspan="2" align="right"><strong>Total Obat</strong></td>
<td align="right"><strong>'.numformat($total_obat).'</strong></td>
</tr>
</tbody>
</table><br>';
}

/* ============ 7. BMHP & ALKES ============ */
$total_bmhp =0; $total_retur_bmhp =0;
$rs = $this->mreg->qobat_apotik_2($idxpasien,$idxdaftar);
if ($rs->getNumRows() > 0 ) {
$i=1;
$output.='<div class="font12"><strong>7. BMHP & ALKES</strong></div>';
$output.='<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="15%">Nota</th>
<th width="50%">Lokasi</th>
<th width="15%">Total</th>
<th width="15%">Retur</th>
</tr>
</thead>
<tbody>';
foreach ($rs->getResultArray() as $rnota ) {
$total_bmhp += $rnota['TOTAL'];
$total_retur_bmhp += $rnota['TOTAL_RETUR'];
$output.='<tr>
<td>'.$i.'</td>
<td>'.$rnota['NOTRX_PENJUALAN'].'</td>
<td>';
if ($rnota['JENIS_RAWAT']=='4') {
$qr = $this->mapp->qkamarkelas($rnota['IDRUANG'])->getRowArray();
$output.= @$qr['NAMA'].' / '.@$rnota['NOTT'];
} else {
$qr = $this->mapp->qpoly($rnota['IDRUANG'])->getRowArray();
$output.= @$qr['NAMA'];
}
$output.=' -> '.$rnota['namadepo'].'</td>
<td align="right">'.numformat($rnota['TOTAL']).'</td>
<td align="right">'.numformat($rnota['TOTAL_RETUR']).'</td>
</tr>';
$i++; 
}
$output.='<tr>
<td colspan="3" align="right"><strong>Total BMHP & Alkes</strong></td>
<td align="right"><strong>'.numformat($total_bmhp).'</strong></td>
<td align="right"><strong>'.numformat($total_retur_bmhp).'</strong></td>
</tr>
</tbody>
</table><br>';
}

/* ============ 8. LAIN-LAIN ============ */
$rs = $this->mreg->qbillranap_by_group_lain($idxpasien,$norawat,'2,3,4,10,11,13,14,15,19,20,21,28,34,35,36,37');
if ($rs->getNumRows() > 0 ) :
$i=1;
$output.='<div class="font12"><strong>8. LAIN-LAIN</strong></div>
<table class="font11" cellspacing="0" cellpadding="1" border="1" width="100%">
<thead>
<tr style="background-color:#eaeaea;">
<th width="5%">No</th>
<th width="55%">Jasa/Tindakan</th>
<th width="15%">Tarif</th>
<th width="8%">Qty</th>
<th width="17%">Subtotal</th>
</tr>
</thead> 
<tbody>';
foreach ($rs->getResultArray() as $row) {
$sub = $row['harga']*$row['QTY'];
$total_lain += $sub;
$total_keringanan_lain += $row['KERINGANAN'];
$output.='<tr>
<td>'.$i.'</td>
<td>'.$row['nama_jasa'].'</td>
<td align="right">'.numformat($row['harga']).'</td>
<td align="center">'.$row['QTY'].'</td>
<td align="right">'.numformat($sub).'</td>
</tr>';
$i++; 
}
$output.='<tr>
<td colspan="4" align="right"><strong>Total Lain-lain</strong></td>
<td align="right"><strong>'.numformat($total_lain).'</strong></td>
</tr>
</tbody>
</table><br>';
endif;

/* ============ TOTAL PEMBAYARAN ============ */
$qb = $this->db->query("select * from t_billing where NORAWAT='".$norawat."' limit 1"); 
$rb = $qb->getRow();
$biaya_admin_bank = (!empty($rb->BAYAR_ADMIN_BANK_RANAP)) ? $rb->BAYAR_ADMIN_BANK_RANAP : 0;
$print_counter = $rb->PRINT_COUNTER+1;
$khash = enc_dec(1,$norawat.$idxpasien.session()->get('idp').datenow());
$security_code = (!empty($rb->KHASH)) ? $rb->KHASH : $khash;

$total_biaya_all = $total_rajal + $total_lab + $total_rad + $total_pa + $total_operasi + $total_nonoperasi + $total_akomodasi + $total_visite + $total_lain;
$total_keringanan_all = $total_keringanan_rajal + $total_keringanan_lab + $total_keringanan_rad + $total_keringanan_pa + $total_keringanan_operasi + $total_keringanan_nonoperasi + $total_keringanan_akomodasi + $total_keringanan_visite + $total_keringanan_lain;
$total_obat_all = $total_obat + $total_bmhp;
$total_bayar = ($total_biaya_all+$total_obat_all)- ($total_keringanan_all+$total_deposit) + $biaya_admin_bank;

$output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
<tbody>
<tr style="border-top:2px solid #000;">
<td width="60%">Total Biaya Tindakan</td>
<td width="5%">Rp.</td>
<td width="35%" align="right">'.numformat($total_biaya_all).'</td>
</tr>';

if ($total_keringanan_all!=0) :
$output.='<tr>
<td>Total Keringanan</td>
<td>Rp.</td>
<td align="right">'.numformat($total_keringanan_all).'</td>
</tr>';
endif;

if ($total_deposit!=0) :
$output.='<tr>
<td>Total Uang Titipan</td>
<td>Rp.</td>
<td align="right">'.numformat($total_deposit).'</td>
</tr>';
endif;

if ($total_obat_all!=0) :
$output.='<tr>
<td>Total Obat, BMHP & Alkes</td>
<td>Rp.</td>
<td align="right">'.numformat($total_obat_all).'</td>
</tr>';
endif;

if ($biaya_admin_bank!=0) :
$output.='<tr>
<td>Admin Bank</td>
<td>Rp.</td>
<td align="right">'.numformat($biaya_admin_bank).'</td>
</tr>';
endif;

$output.='<tr style="border-top:2px solid #000;">
<td><strong>TOTAL BAYAR</strong></td>
<td><strong>Rp.</strong></td>
<td align="right"><strong>'.numformat($total_bayar).'</strong></td>
</tr>
<tr>
<td colspan="3"><em>'.Terbilang($total_bayar).' rupiah</em></td>
</tr>
</tbody>
</table><br>';

$output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
<tr>
<td width="30%">
Kepanjen, '.dateformatindo(datenow(),2).'<br>
Petugas Kasir<br><br><br>
('.$this->simrs->get_nama_karyawan(session()->get('idp')).')
</td>
<td width="40%" align="center">
Security Code: '.$security_code.'<br>
Cetakan Ke-'.$print_counter.'
</td>
<td width="30%">
Penerima<br><br><br><br>
(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)
</td>
</tr>
</table>';

$output.='</page> 
</body>
</html>';

echo $output;
?>
