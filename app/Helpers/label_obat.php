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
        width: 60mm;
        height: 40mm;
        padding: 1.2mm;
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

    .farmasi, .rs-nama {
        font-size: 4pt;
        font-weight: bold;
    }

    .alamat {
        font-size: 3pt;
    }

    .meta-table {
        width: 100%;
        font-size: 5.5pt;
        border-collapse: collapse;
        margin-top: 0.5mm;
    }

    .meta-table td {
        padding: 0;
        line-height: 1.2;
    }

    .meta-table td:nth-child(1) { width: 15mm; }
    .meta-table td:nth-child(2) { width: 2mm; text-align: center; }
    .meta-table td:nth-child(3) { font-weight: bold; }

    .nama-obat {
        text-align: center;
        font-size: 8pt;
        font-weight: bold;
        margin: 1mm 0;
        word-break: break-word;
    }

    .aturan {
        border-top: 1px dashed #000;
        margin-top: 0.6mm;
        padding-top: 0.6mm;
        font-size: 6pt;
        text-align: center;
        font-weight: bold;
    }

    .warning {
        border-top: 1px dashed #000;
        margin-top: 0.6mm;
        padding-top: 0.6mm;
        font-size: 5.5pt;
        text-align: center;
        font-weight: bold;
    }
}

</style>


</head>

<body>

<?php foreach ($obat as $l): ?>
<div class="label">

    <!-- HEADER RS -->
    <div class="rs-header">
        <img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_KECIL?>" class="logo">
        <div class="rs-text">
            <div class="farmasi">INSTALASI FARMASI</div>
            <div class="rs-nama"><?= strtoupper(METATITLE) ?></div>
            <div class="alamat"><?= CONTACT_ADDRESS ?></div>
        </div>
    </div>

    <!-- META PASIEN -->
    <table class="meta-table">
        <tr>
            <td>No.RM</td><td>:</td>
            <td><?= $l['NOMR'] ?></td>
        </tr>
        <tr>
            <td>Tgl Lahir</td><td>:</td>
            <td><?= dateformatindo($l['TGLLAHIR'], 25) ?></td>
        </tr>
        <tr>
            <td>Tgl Resep</td><td>:</td>
            <td><?= dateformatindo($l['TGL_RESEP'], 25) ?></td>
        </tr>
        <tr>
            <td>Poli/Ruang</td><td>:</td>
            <td><?= $l['NAMAPOLY'] ?? $l['NAMARUANG'] ?></td>
        </tr>
        <tr>
            <td>Nama Pasien</td><td>:</td>
            <td style="font-size: ;"><?= strtoupper($l['PASIEN']) ?></td>
        </tr>
    </table>

    <!-- NAMA OBAT -->
    <div class="nama-obat">
        <?= strtoupper($l['NAMA_OBAT']) ?>
    </div>

    <!-- JUMLAH & EXPIRED -->
    <table class="meta-table">
        <tr>
            <td>Expired</td><td>:</td>
            <td><?= $l['EXPIRED'] ?? '-' ?></td>
        </tr>
        <tr>
            <td>Jumlah</td><td>:</td>
            <td><?= $l['JUMLAH'] ?></td>
        </tr>
    </table>

    <!-- ATURAN -->
    <div class="aturan">
        <?= $l['SIGNA'] ?>. <?= $l['WAKTU'] ?>. <?= $l['KETERANGAN'] ?>
    </div>

    <!-- WARNING -->
    <div class="warning">
        OBAT INI TIDAK BOLEH DIBERIKAN TANPA RESEP DOKTER
    </div>

</div>

<?php endforeach; ?>

<script>
window.print();
</script>

</body>
</html>
