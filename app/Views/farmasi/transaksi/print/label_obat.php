<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Label Obat</title>

<style>
@media print {
    @page {
        size: 60mm 40mm;
        margin: 0;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .label {
        border: 1px #000 solid;
        width: 60mm;
        height: 40mm;
        padding: 1.2mm;
        /* margin-left: 1mm; */
        box-sizing: border-box;
        page-break-after: always;
        display: flex;
        flex-direction: column;
    }

    .rs-header {
        display: flex;
        align-items: center;
        gap: 2mm;
    }

    .logo {
        width: 5mm;
        height: 5mm;
        object-fit: contain;
    }

    .rs-text {
        line-height: 1.05;
    }

    .rs-nama {
        font-size: 4.5pt;
        font-weight: bold;
    }

    .alamat {
        font-size: 3.5pt;
    }

    .meta-table {
        width: 100%;
        font-size: 5.5pt;
        border-collapse: collapse;
        margin-top: 1mm;
    }

    .meta-table td {
        padding: 0;
        line-height: 1.8;
    }

    .meta-table td:nth-child(1) { width: 10mm; }
    .meta-table td:nth-child(2) { width: 2mm; text-align: center; }
    .meta-table td:nth-child(3) { font-weight: bold; }
    .meta-table td:nth-child(4) { width: 10mm; }
    .meta-table td:nth-child(5) { width: 2mm; text-align: center; }
    .meta-table td:nth-child(6) { font-weight: bold; }

    .nama-pasien {
        text-align: center;
        font-size: 7.5pt;
        font-weight: bold;
        word-break: break-word;
    }

    .nama-obat {
        text-align: center;
        font-size: 7.5pt;
        font-weight: bold;
        word-break: break-word;
    }

    .aturan {
        text-align: left;
        font-size: 6pt;
        font-weight: bold;
        word-break: break-word;
        margin-top: 1mm;
    }
    .meta-table-data {
        font-weight: bold;
        font-size: 7pt;
    }
}

</style>


</head>

<body>

<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
foreach ($obat as $l): ?>
<?php $isBentukLuar = (isset($l['IDBENTUK']) && ((string)$l['IDBENTUK'] === '4' || strtoupper((string)$l['IDBENTUK']) === 'OBAT LUAR')); ?>
<div class="label" style="background-color: <?= $isBentukLuar ? 'DeepSkyBlue' : '#fff' ?>;">

    <!-- HEADER RS -->
    <div class="rs-header">
        <img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_KECIL?>" class="logo">
        <div class="rs-text">
            <div class="rs-nama"><?= strtoupper(METATITLE) ?></div>
            <div class="alamat"><?= CONTACT_ADDRESS ?></div>
        </div>
    </div>

    <table class="meta-table">
        <tr>
            <td width="20%">Tgl Resep</td>
            <td width="2%">:</td>
            <td width="27%" class="meta-table-data"><?= dateformatindo($l['TGL_RESEP'], 8) ?></td>
            <td width="16%">Tgl Lahir</td>
            <td width="2%">:</td>
            <td width="32%" class="meta-table-data"><?= dateformatindo($l['TGLLAHIR'], 8) ?></td>
        </tr>
    </table>
    <!-- META PASIEN -->
    <table class="meta-table" style="margin-top: -0.5mm; margin-bottom: 0.4mm;">
        <!-- <tr>
            <td>No. Rawat</td><td>:</td>
            <td><?= $norawat ?></td>
        </tr> -->
        <tr>
            <td width="20%">No.RM</td>
            <td width="2%">:</td>
            <td width="25%" class="meta-table-data"><?= $l['NOMR'] ?></td>
            <td width="16%">Klinik/Ruang</td>
            <td width="2%">:</td>
            <td width="32%" class="meta-table-data"><?= $l['NAMAPOLY'] ?? $l['NAMARUANG'] ?></td>
            
        </tr>
    </table>

    <!-- NAMA -->
    <div class="nama-pasien">
        <?= $l['PASIEN'] ?>
    </div>
    <div style="border-bottom: 1px #000 solid; margin:0.5mm 0;"></div>

    

    <!-- NAMA OBAT -->
    <div class="nama-obat">
        <?= $l['NAMA_OBAT'] ?>
    </div>

    <!-- ATURAN -->
    <div class="aturan meta-table-data" style="border: 0.05mm #000 solid; padding: 0.5mm;">
        <?= $l['SIGNA'] ?><?= $l['WAKTU'] ? '. '. $l['WAKTU'] : '' ?><?= $l['KETERANGAN'] ? '. '. $l['KETERANGAN'] : '' ?>
    </div>

    <!-- JUMLAH & EXPIRED -->
    <table class="meta-table">
        <tr>
            <td width="20%" >Expired</td><td width="2%">:</td>
            <td width="25%" class="meta-table-data"><?= dateformatindo($l['EXPIRED_DATE'], 8) ?? '-' ?></td>
            <td width="20%">BUD</td><td width="2%">:</td>
            <td width="25%" class="meta-table-data"><?= $bud[$l['ID']] == '' ? '-' : $bud[$l['ID']] ?></td>
        </tr>
        <tr>
            <td width="20%">Jumlah Obat</td><td width="2%">:</td>
            <td width="25%" class="meta-table-data"><?= $helper->formatStok($l['JUMLAH']) ?></td>
            <td width="20%">Bentuk Obat</td><td width="2%">:</td>
            <td width="25%" class="meta-table-data" style="font-size: 5pt;"><?= $l['IDBENTUK'] ?? '-' ?></td>
        </tr>
    </table>
</div>

<?php endforeach; ?>

<script>
window.print();
</script>

</body>
</html>
