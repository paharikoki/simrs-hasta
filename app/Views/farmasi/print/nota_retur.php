<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Nota Resep</title>

<style>
@page {
    size: 80mm auto;
    margin: 0;
}
@media print {
    body {
        width: 80mm;
        font-family: 'Courier New', Courier, monospace;
        font-size: 11px;
        padding: 4px;
        color:#000;
        margin: 0;
        padding: 0;
    }
    .no-print { display: none; }
}

body{
    width: 80mm;
    font-family: 'Courier New', Courier, monospace;
    font-size: 11px;
    padding: 4px;
    color:#000;
    margin: 0;
    padding: 0;
}

.center{text-align:center;}
.right{text-align:right;}
.bold{font-weight:bold;}

hr{
    border:none;
    border-top:1px dashed #000;
    margin:6px 0;
}

table{
    width:100%;
    border-collapse:collapse;
}

td{
    vertical-align:top;
    padding:2px 0;
}

.item-name{
    font-weight:bold;
}
.footer-space{
    margin-top:25px;
}
.small{
    font-size:10px;
}
table.items {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; /* WAJIB */
}

.items td {
    vertical-align: top;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.col-nama  { width: 50%; }
.col-jml   { width: 20%; text-align: right; }
.col-total { width: 30%; text-align: right; }

.ttd-gap {
    height: 12mm;
}
</style>
</head>

<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lsimrs;
use App\Models\Mrajal;
use App\Models\Mranap;

$lib = new Lsimrs();
$helper = new BpjsHelper();

$id_pasien = $transaksi['IDXPASIEN'];
$id_daftar = $transaksi['IDXDAFTAR'];
$notrx = $transaksi['KODE_TRX'];
$jenis_rawat = $transaksi['JENIS_RAWAT'];
$dpjp = $transaksi['DPJP'];
$nama_kamar = '';
$nama_poli = '';
$carabayar = '';
$nomr = '';
$jk = '';

$verifikator = '';
$pembuat = '';
$ttdpembuat = '';
$ttdverifikator = '';

if($jenis_rawat == '4') {
    $model = new Mranap();
    $detailPasien = $model->get_pasien_ranap_1($id_daftar, $id_pasien)->getRowArray();
    $nama_kamar = $detailPasien['namakamar'];
    $carabayar = $detailPasien['carabayar'];
    $nomr = $detailPasien['NOMR'];
    $jk = $detailPasien['JENISKELAMIN'] == 'L' ? 'Laki-laki' : 'Perempuan';
} else {
    if($jenis_rawat != '') {
        $model = new Mrajal();
        $detailPasien = $model->get_pasien_bykunjungan($id_daftar, $id_pasien)->getRowArray();
        $nama_poli = $detailPasien['namaklinik'];
        $carabayar = $detailPasien['carabayar'];
        $nomr = $detailPasien['NOMR'];
        $jk = $detailPasien['JENISKELAMIN'] == 'L' ? 'Laki-laki' : 'Perempuan';
    }
}

if($transaksi['CREATED_BY'] != '' && $transaksi['CREATED_BY'] != 0) {
    $pembuat = $lib->get_nama_karyawan($transaksi['CREATED_BY']);
    $ttdpembuat = $lib->dsp_ttd_small($transaksi['CREATED_BY']);
}
if($transaksi['UPDATED_BY'] != '' && $transaksi['UPDATED_BY'] != 0) {
    $verifikator = $lib->get_nama_karyawan($transaksi['UPDATED_BY']);
    $ttdverifikator = $lib->dsp_ttd_small($transaksi['UPDATED_BY']);
}

$namaPasien = $detailPasien['NAMA'];
?>

<body onload="window.print()">

<div class="center bold">
    IFRS RSKB "HASTA HUSADA"<br>
</div>
<div class="center small">
    Jl. Bromo No. 98-100 Kepanjen<br>
    Telp: (0341) 399499
</div>

<hr>

<div class="center bold">
    NOTA RETUR RESEP<br>
    <?= date('d/m/Y H:i', strtotime(($transaksi['UPDATED_DATE'] ?? $transaksi['CREATED_DATE'])))  ?>
</div>

<hr>

<table>
<tr>
    <td>No Transaksi</td>
    <td>: <?= $notrx ?></td>
</tr>
<tr>
    <td>Pasien</td>
    <td>: <?= $namaPasien ?></td>
</tr>
<?= $jk != '' ? '<tr><td>Jenis Kelamin</td><td>: '. $jk .'</td></tr>' : '' ?>
<?= $nomr != '' ? '<tr><td>No. RM</td><td>: '. $nomr .'</td></tr>' : '' ?>
<?= $carabayar != '' ? '<tr><td>Cara Bayar</td><td>: '. $carabayar .'</td></tr>' : '' ?>
<?= $nama_poli != '' ? '<tr><td>Poliklinik</td><td>: '. $nama_poli .'</td></tr>' : '' ?>
<?= $nama_kamar != '' ? '<tr><td>Ruangan</td><td>: '. $nama_kamar .'</td></tr>' : '' ?>
<?= $dpjp ? '<tr><td>Dokter</td><td>: '. $dpjp .'</td></tr>' : '' ?>
</table>

<table class="items">
    <tr style="font-weight:bold;">
        <td class="col-nama">Nama Barang</td>
        <td class="col-jml">Jml</td>
        <td class="col-total">Total</td>
    </tr>
</table>

<hr>

<table class="items">
<?php 
$totalAll = 0;
$diskonAll = 0;
$racikke = 1;
foreach ($detailObat as $item): 
    $subtotal = $item['HARGA'] * $item['JUMLAHRETUR_VERIF'];
    $totalAll += $item['TOTAL'] ?? $subtotal; ?>
    <tr>
        <td class="col-nama bold">
            <?= strtoupper($item['NAMA_OBAT']) ?>
        </td>
        <td class="col-jml bold">
            <?= $helper->formatAngka($item['JUMLAHRETUR_VERIF'], 3) ?>
        </td>
        <td class="col-total bold">
            <?= $helper->formatAngka($subtotal) ?>
        </td>
    </tr>
<?php endforeach; ?>
</table>
<hr>
<table>
<tr>
    <td class="bold">TOTAL</td>
    <td class="right bold">Rp <?= $helper->formatAngka($totalAll) ?></td>
</tr>
</table>

<div class="footer-space center">
    <table>
    <tr>
        <td>Pembuat</td>
        <td>Verifikator</td>
    </tr>
    <tr class="ttd-gap">
        <td>
            <?= $ttdpembuat?>
        </td>
        <td>
            <?= $ttdverifikator?>
        </td>
    </tr>
    <tr>
        <td><?= $pembuat ?></td>
        <td><?= $verifikator ?></td>
    </tr>
    </table>
</div>

<hr>

<div class="center small">
    Barang sudah di proses retur
</div>

<div class="no-print center" style="margin-top:15px;">
    <button onclick="window.print()">Cetak Ulang</button>
</div>

</body>
</html>
