<?php
use App\Models\Mapp;
$this->mapp = new Mapp();

$data = $row[0]; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Label - <?= $data['NAMA'] ?></title>
    <style>
        @media print {
            @page {
                /* size: 55mm 20mm ; */
                size: 55mm 20mm landscape;
                margin: 0;
                padding: 0 !important;
            }
            * {
                margin: 0;
                padding: 0;
            }
            body {
                margin: 0;
                font-family: Arial, sans-serif;
            }

            .label-box {
                width: 55mm;
                height: 20mm;
                overflow: hidden;
                /* border: 0.2mm solid black; */
            }

            .label-box:not(:last-child) {
                page-break-after: always;
                break-after: page;
            }

            /* Baris 1: Nama RS (kiri) + No MR badge (kanan) */
            .row-header {
                margin-top: 1mm;
                display: flex;
                justify-content: space-evenly;
                align-items: center;
                line-height: 1.1;
            }
            .rs-name {
                margin-top: 0.5mm;
                font-size: 6.5pt;
                white-space: nowrap;
                font-weight: bold;
            }
            .nomr-badge {
                font-weight: bold;
                font-size: 10pt !important;
                padding: 0px 1mm;
                letter-spacing: 0.3px;
                flex-shrink: 0;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Baris 2: NIK + Tanggal + JK */
            .row-info {
                justify-content: center;
                display: flex;
                align-items: center;
                gap: 1mm;
                line-height: 1.1;
                margin-top: 0.3mm;
            }
            .row-info span {
                font-size: 7pt;
                white-space: nowrap;
                flex-shrink: 0;
            }
            .row-info .sep {
                font-size: 5pt;
                margin-top: -1mm;
                margin-left: -0.5mm;
                margin-right: -0.5mm;
            }
            .nik-info{
                text-align: center;
                margin-top: -1.5mm;
            }
            .nik-info span {
                font-size: 7.5pt !important;
                margin: -1.5mm;
                flex-shrink: 0;
            }

            /* Baris 3: Nama pasien */
            .patient-name {
                font-size: 9pt;
                width: 100%;
                font-weight: bold;
                text-align: center;
                text-transform: uppercase;
                line-height: 1.1;
                margin-top: 0.3mm;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Baris 4: Alamat */
            .alamat {
                font-size: 6pt;
                text-transform: uppercase;
                line-height: 1.10;
                margin-top: 0.2mm;
                overflow: hidden;
                text-align: center;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
            }
            
        }
    </style>
</head>
<body onload="window.print()">
    <!-- <?php foreach ($data as $key => $value): ?>
    <p><?= htmlspecialchars($key) ?>: <?= htmlspecialchars($value) ?></p>
<?php endforeach; ?> -->
<?php 

$namaKota = "";
if ($data['IDKOTA'] != '' && $data['IDKOTA'] != '0') {
    $qkota = $this->mapp->qkota($data['IDKOTA'])->getRowArray();
    if ($qkota) {
        $namaKota = ' '.str_ireplace('Kabupaten', 'KAB. ', $qkota['NAMAKOTA']);
    }
}
$namaKecamatan = "";
if ($data['IDKECAMATAN'] != '' && $data['IDKECAMATAN'] != '0') {
    $qkec = $this->mapp->qkecamatan($data['IDKECAMATAN'])->getRowArray();
    if ($qkec) {
        $namaKecamatan = " " . str_ireplace('Kecamatan', 'KEC. ', $qkec['NAMAKECAMATAN']);
    }
}
$namaKelurahan = "";
if ($data['IDKELURAHAN'] != '' && $data['IDKELURAHAN'] != '0') {
    $qkab = $this->mapp->qkelurahan($data['IDKELURAHAN'])->getRowArray();
    if ($qkab) {
        $namaKelurahan = " " . str_ireplace('Kelurahan', 'KEL. ', $qkab['NAMAKELURAHAN']);
    }
}

$full_name = (trim($data['TITLE']) != '') ? $data['TITLE'] . ' ' . $data['NAMA'] : $data['NAMA'];
$jumlahStiker = isset($jumlah_stiker) ? (int) $jumlah_stiker : 1;
if ($jumlahStiker < 1) {
    $jumlahStiker = 1;
}
?>
<?php for ($i = 0; $i < $jumlahStiker; $i++): ?>
    <div class="label-box">

        <!-- Baris 1: Nama RS + No MR badge -->
        <div class="row-header">
            <span class="rs-name">RSK Bedah Hasta Husada Kepanjen</span>
        </div>

        <!-- Baris 2: NIK + Tanggal Lahir + Jenis Kelamin -->
        <div class="row-info">
            <span class="nomr-badge"><?= $data['NOMR'] ?></span>
            <span><?= dateformatindo($data['TGLLAHIR'], 8) ?></span>
            <span><?= get_jenis_kelamin($data['JENISKELAMIN']) ?></span>
        </div>

        <!-- Baris 3: Nama Pasien -->
        <div class="patient-name"><?= $full_name ?></div>

        <div class="nik-info">
             <span>NIK:<?= $data['NOKTP'] ?></span>
        </div>
        <!-- Baris 4: Alamat -->
        <div class="alamat"><?= $data['ALAMAT'] .$namaKelurahan. $namaKecamatan . $namaKota  ?></div>

    </div>
<?php endfor; ?>

</body>
</html>
