<?php

use App\Models\Mapp;

$this->mapp = new Mapp();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Sensus Harian Rawat Inap</title>
    <link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            padding: 20px;
            background-color: #fff;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            border: 2px solid #000;
            padding: 15px;
            background-color: white;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .logo {
            width: 60px;
            height: 60px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .header-title {
            text-align: center;
            flex: 1;
        }

        .header-title h2 {
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
        }

        .header-title p {
            font-size: 12px;
            font-weight: bold;
        }

        .header-info {
            display: flex;
            gap: 30px;
            width: 250px;
            font-size: 10px;
        }

        .header-info div {
            display: flex;
            flex-direction: column;
        }

        .header-info label {
            font-weight: bold;
        }

        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
        }

        .info-group {
            font-size: 10px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .info-group label {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10px;
        }

        table th,
        table td {
            padding: 5px;
            text-align: center;
        }

        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        table td {
            height: 20px;
        }
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000;
        }
        .table-bordered-bottom th,
        .table-bordered-bottom td {
            border-bottom: 1px solid #000;
        }

        .section-title {
            font-weight: bold;
            background-color: #f0f0f0;
            padding: 5px;
            border: 1px solid #000;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        .rekapitulasi {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }

        .recap-box {
            border: 1px solid #000;
            padding: 10px;
        }

        .recap-box h4 {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
            font-size: 10px;
        }

        .recap-item {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            font-size: 10px;
        }

        .recap-item label {
            font-weight: normal;
        }

        .keterangan {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 15px;
        }

        .keterangan h4 {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
            font-size: 10px;
        }

        .keterangan-item {
            padding: 3px 0;
            font-size: 10px;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            font-size: 10px;
        }

        .signature-item {
            text-align: center;
            width: 30%;
        }

        .signature-item p {
            margin-top: 50px;
            border-top: 1px solid #000;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 9px;
            font-style: italic;
        }

        @media print {
            body {
                padding: 0;
            }

            .container {
                border: none;
            }
        }
    </style>
</head>

<body>
    <?php
        $tgl_filter_db = !empty($tgl_filter) ? date('Y-m-d', strtotime($tgl_filter)) : '';
        $pasien_awal = 0;
        $pasien_masuk_rs = 0;
        
        foreach ($pasien_masuk as $pm) {
            $tgl_masuk = !empty($pm['TGL_MASUKRS']) ? date('Y-m-d', strtotime($pm['TGL_MASUKRS'])) : '';
        
            if ($tgl_masuk !== '' && $tgl_filter_db !== '' && $tgl_masuk < $tgl_filter_db) {
                $pasien_awal++;
            } elseif ($tgl_masuk !== '' && $tgl_filter_db !== '' && $tgl_masuk === $tgl_filter_db) {
                $pasien_masuk_rs++;
            }
        }
    ?>
    <div class="container">
        <!-- Header -->

        <div id="printhead" style="border-bottom: solid #000 2px; margin-bottom: 10px;">
            <table width="100%" border="0" class="font12" cellpadding="2" cellspacing="0">
                <thead valign="top">
                    <tr>
                        <td width="10%" align="center" valign="middle"><img
                                src="<?= UPLOAD_URL ?>images/logo/<?= LOGO_BESAR ?>" height="60"></td>
                        <td width="50%" align="center" valign="middle">
                            <span class="font14"><strong><?= METATITLE ?></strong><br>
                                <span class="font11"><?= CONTACT_ADDRESS ?><br>
                                    Telp. <?= CONTACT_PHONE ?> <?php if (CONTACT_FAX != ''):
                                        echo ', Fax. ' . CONTACT_FAX;
                                    endif; ?><br>
                                    Website : <?= WEBSITE ?></span>
                        </td>
                        <td width="40%" valign="top" style="text-align: left;">
                            <div class="rcorners2" style="font-size: 9px; text-align: left;">
                                <table width="100%" cellpadding="1" cellspacing="0">
                                    <tr style="margin: 0; padding: 0;">
                                        <td style="text-align:left;">Tanggal</td>
                                        <td style="text-align:left;">:</td>
                                        <td style="text-align:left;"><?= dateformatindo($tgl_filter, 3); ?></td>
                                    </tr>
                                    <tr style="margin: 0; padding: 0;">
                                        <td style="text-align:left;">Ruang / Jumlah Bed</td>
                                        <td style="text-align:left;">:</td>
                                        <td style="text-align:left;"><?= $ruang ?> / <?= $jumlah_tt ?></td>
                                    </tr>
                                    <tr style="margin: 0; padding: 0;">
                                        <td style="text-align:left;">Jumlah Pasien</td>
                                        <td style="text-align:left;">:</td>
                                        <td style="text-align:left;"><?= $pasien_awal + $pasien_masuk_rs ?></td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>
                </thead>
            </table>
        </div>




        <!-- Informasi Dasar -->
        <div class="info-section">
            <div class="info-group">
                <label>TANGGAL : <?php echo dateformatindo($tgl_filter, 3); ?></label>
            </div>
            <div class="info-group">
                <label>JUMLAH BED : <?php echo count($pasien_masuk); ?></label>
            </div>
        </div>

        <!-- Deskripsi Kolom -->
        <table style="font-size: 9px; margin-bottom: 10px;">
            <tr>
                <td style="padding: 3px; border: 1px solid #000; font-weight: bold; width: 5%;">JP
                </td>
                <td style="padding: 3px; border: 1px solid #000;">Jenis Pelayanan: 1=Anak 2=Bedah
                    3=Dalam 6=Jantung 7=Kulit 8=Mata 9=Obgyn 10=Ortho 11=Lain-lain</td>
            </tr>
            <tr>
                <td style="padding: 3px; border: 1px solid #000; font-weight: bold;">PM</td>
                <td style="padding: 3px; border: 1px solid #000;">Pasien Masuk: 1=Sendiri;
                    2=Rujukan; 3=Lahir</td>
            </tr>
            <tr>
                <td style="padding: 3px; border: 1px solid #000; font-weight: bold;">DM</td>
                <td style="padding: 3px; border: 1px solid #000;">Daftar Masuk: 1=Didampingi; 2=APS
                    (Alas Permintaan Sendiri); 3=Dirujuk; 4=Melaporkan Diri; 5=Lain-lain</td>
            </tr>
            <tr>
                <td style="padding: 3px; border: 1px solid #000; font-weight: bold;">PPM</td>
                <td style="padding: 3px; border: 1px solid #000;">Pasien Pindahan Mati: 1=Mati < 48 Jam; 2=Mati> 48 Jam
                </td>
            </tr>
            <tr>
                <td style="padding: 3px; border: 1px solid #000; font-weight: bold;">MKHS</td>
                <td style="padding: 3px; border: 1px solid #000;">Masuk & Keluar hari sama: 1=Keluar
                    Hidup; 2=Keluar Mati</td>
            </tr>
        </table>

        <!-- Tabel Pasien Masuk -->
        <div class="section-title">PASIEN MASUK RUMAH SAKIT</div>
        <table class="table-bordered">
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>JP</th>
                    <th>PM</th>
                    <th>Kamar</th>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>JP</th>
                    <th>PM</th>
                    <th>Kamar</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (!empty($pasien_masuk)) {
                    $count = 0;
                    foreach ($pasien_masuk as $pm) {
                        // Filter: hanya tampilkan pasien yang masuk pada hari ini
                        $tgl_masuk = !empty($pm['TGL_MASUKRS']) ? date('Y-m-d', strtotime($pm['TGL_MASUKRS'])) : '';
                        if ($tgl_masuk !== $tgl_filter_db) {
                            continue; // Skip pasien yang bukan masuk hari ini
                        }
                        
                        if ($count % 2 == 0) {
                            if ($count > 0) echo '</tr>';
                            echo '<tr>';
                        }
                ?>
                <td><?php echo $pm['NOMR']; ?></td>
                <td><?php echo html_decode($pm['namapasien']); ?></td>
                <td><?php
                switch ($pm['KDPOLY']) {
                    case '1':
                        echo '1';
                        break;
                    case '2':
                        echo '2';
                        break;
                    case '3':
                        echo '3';
                        break;
                    case '6':
                        echo '4';
                        break;
                    case '7':
                        echo '5';
                        break;
                    case '8':
                        echo '6';
                        break;
                    case '9':
                        echo '7';
                        break;
                    case '10':
                        echo '8';
                        break;
                    case '12':
                        echo '9';
                        break;
                    case '13':
                        echo '10';
                        break;
                    default:
                        echo '11';
                } ?></td>
                <td><?php
                $tgl_lahir = !empty($pm['TGLLAHIR']) ? new DateTime($pm['TGLLAHIR']) : null;
                $tgl_masuk = !empty($pm['TGL_MASUKRS']) ? new DateTime($pm['TGL_MASUKRS']) : null;
                
                if (!empty($pm['KDRUJUK'] == '99')) {
                    echo '1';
                } elseif (!empty($pm['KDRUJUK'] != '99') and !empty($pm['KDRUJUK'] != '')) {
                    echo '2';
                } elseif ($tgl_lahir && $tgl_masuk && $tgl_lahir->format('Y-m-d') == $tgl_masuk->format('Y-m-d')) {
                    echo '3';
                } else {
                    echo '';
                }
                ?></td>
                <td>
                    <?php
                    if (isset($pm['idcarabayar']) == '2') {
                        echo $pm['namakamar'] . '<br/>' . $pm['carabayar'] . ' (' . $this->mapp->get_kelas($pm['KELAS_RAWAT'] ?? '') . ')';
                    } else {
                        echo '';
                    }
                    ?></td>
                <?php 
                        $count++;
                    }
                    if ($count > 0) echo '</tr>';
                } else {
                ?>
                <tr>
                    <td colspan="12" style="text-align: center;">Tidak ada data pasien masuk</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Tabel Pasien Keluar -->
        <div class="section-title">PASIEN KELUAR RUMAH SAKIT</div>
        <table class="table-bordered">
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>JP</th>
                    <th>Kamar</th>
                    <th>Kelas</th>
                    <th>Tgl. MRS</th>
                    <th>Lama Rawat</th>
                    <th>PKH</th>
                    <th>PKM</th>
                    <th>MKHS</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (!empty($pasien_keluar)) {
                    foreach ($pasien_keluar as $pk) {
                        $los = 0;
                        if (!empty($pk['TGL_MASUKRS']) && !empty($pk['TGL_KELUARRS'])) {
                            try {
                                $tgl_masuk = new DateTime($pk['TGL_MASUKRS']);
                                $tgl_keluar = new DateTime($pk['TGL_KELUARRS']);
                                $los = $tgl_keluar->diff($tgl_masuk)->days + 1;
                            } catch (Exception $e) {
                                $los = 0;
                            }
                        }
                ?>
                <tr>
                    <td><?php echo $pk['NOMR']; ?></td>
                    <td><?php echo html_decode($pk['namapasien']); ?></td>
                    <td><?php
                    switch ($pk['KDPOLY']) {
                        case '1':
                            echo '1';
                            break;
                        case '2':
                            echo '2';
                            break;
                        case '3':
                            echo '3';
                            break;
                        case '6':
                            echo '4';
                            break;
                        case '7':
                            echo '5';
                            break;
                        case '8':
                            echo '6';
                            break;
                        case '9':
                            echo '7';
                            break;
                        case '10':
                            echo '8';
                            break;
                        case '12':
                            echo '9';
                            break;
                        case '13':
                            echo '10';
                            break;
                        default:
                            echo '11';
                    } ?></td>
                    <td><?php echo $pk['namakamar']; ?></td>
                    <td>
                        <?php
                        if (isset($pk['idcarabayar']) == '2') {
                            echo $pk['carabayar'] . ' (' . $this->mapp->get_kelas($pk['KELAS_RAWAT'] ?? '') . ')';
                        } else {
                            echo '';
                        }
                        ?></td>
                    <td><?php echo dateformatindo($pk['TGL_MASUKRS'], 92); ?></td>
                    <td><?php echo $los; ?></td>
                    <td>1</td>
                    <td><?php
                    $pkm = '';
                    if (!empty($pk['ALASAN_KELUAR'])) {
                        switch ($pk['ALASAN_KELUAR']) {
                            case '7':
                                $pkm = '1';
                                break;
                            case '9':
                                $pkm = '2';
                                break;
                            default:
                                $pkm = '-';
                        }
                    } else {
                        $pkm = '-';
                    }
                    echo $pkm; ?></td>
                    <td>
                        <?php
                        $mkhs = '';
                        $tgl_masuk = !empty($pk['TGL_MASUKRS']) ? new DateTime($pk['TGL_MASUKRS']) : null;
                        $tgl_keluar = !empty($pk['TGL_KELUARRS']) ? new DateTime($pk['TGL_KELUARRS']) : null;
                        
                        if ($tgl_masuk->format('Y-m-d') == $tgl_keluar->format('Y-m-d')) {
                            if ($pk['STATUS_KELUAR'] == '1' || $pk['STATUS_KELUAR'] == '4' || $pk['STATUS_KELUAR'] == '8') {
                                $mkhs = '1';
                            } elseif ($pk['STATUS_KELUAR'] == '7' || $pk['STATUS_KELUAR'] == '9') {
                                $mkhs = '2';
                            } else {
                                $mkhs = '-';
                            }
                        } else {
                            $mkhs = '-';
                        }
                        echo $mkhs;
                        
                        ?></td>
                    <td><?php echo !empty($pk['NAMASTATUS']) ? $pk['NAMASTATUS'] : '-'; ?></td>
                </tr>
                <?php 
                    }
                } else {
                ?>
                <tr>
                    <td colspan="11" style="text-align: center;">Tidak ada data pasien keluar</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Rekapitulasi -->
        <div class="section-title">REKAPITULASI</div>
        <div class="rekapitulasi">
            <div class="recap-box">
                <h4>A. Pasien Masuk</h4>
                <div class="recap-item">
                    <label>1. Pasien Awal</label>
                    <span><?php echo $pasien_awal; ?></span>
                </div>
                <div class="recap-item">
                    <label>2. Pasien Masuk RS</label>
                    <span><?php echo $pasien_masuk_rs; ?></span>
                </div>
                <div class="recap-item">
                    <label>3. Pasien Pindahan</label>
                    <span>0</span>
                </div>
                <div class="recap-item" style="font-weight: bold;">
                    <label>B. Jumlah Pasien Dirawat (1+2+3)</label>
                    <span><?php echo $pasien_awal + $pasien_masuk_rs ; ?></span>
                </div>
                <div class="recap-item">
                    <label>C. Jumlah Lama Rawat</label>
                    <span><?php echo count($pasien_keluar); ?></span>
                </div>
                <div class="recap-item">
                    <label>D. Jumlah Pasien Sisa (B-C)</label>
                    <span><?php echo $pasien_awal + $pasien_masuk_rs + 0 - count($pasien_keluar); ?></span>
                </div>
                <div class="recap-item">
                    <label>E. Jumlah Hari Perawatan (D+H)</label>
                    <span>1</span>
                </div>
            </div>

            <div class="recap-box">
                <h4>F. Pasien Keluar</h4>
                <div class="recap-item">
                    <label>1. Pasien Keluar Hidup</label>
                    <span><?php echo count(array_filter($pasien_keluar, fn($item) => !in_array($item['ALASAN_KELUAR'], [7, 9]))); ?></span>
                </div>
                <div class="recap-item">
                    <label>2. Pasien Keluar Mati</label>
                    <span><?php echo count(array_filter($pasien_keluar, fn($item) => in_array($item['ALASAN_KELUAR'], [7, 9]))); ?></span>
                </div>
                <div class="recap-item">
                    <label>3. Pasien Dipindahkan</label>
                    <span>0</span>
                </div>
                <div class="recap-item" style="font-weight: bold;">
                    <label>G. Jumlah Pasien Keluar (1+2+3)</label>
                    <span><?php echo count($pasien_keluar) + 0 + 0; ?></span>
                </div>
                <div class="recap-item">
                    <label>H. Jumlah Pasien MKHS</label>
                    <span>0</span>
                </div>
            </div>
        </div>

        <!-- Keterangan -->
        <div class="keterangan">
            <h4>KETERANGAN</h4>
            <div class="keterangan-item">
                1. Diisi sesuai dengan kode yang telah tersedia
            </div>
            <div class="keterangan-item">
                2. Harap dicek kebenaran & kelengkapan data sebelum dilaporkan
            </div>
            <div class="keterangan-item">
                3. Diambil oleh unit Rekam Medis setiap hari pada pukul 07:00 WIB
            </div>
        </div>

        <!-- Tanda Tangan -->
        <div class="signature">
            <div class="signature-item">
                <p>Diverifikasi Oleh,<br>Perawat</p>
            </div>
            <div class="signature-item">
                <p>Rekam Medis,<br> <?php echo !empty($nama_verifikator) ? $nama_verifikator : '..........................'; ?></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            Dicetak tanggal: <?php echo date('d/m/Y H:i:s'); ?>
        </div>
    </div>

    <script>
        // Auto-trigger print dialog on page load
        window.onload = function() {
            window.print();
        };
        console.log('Jumlah px masuk: ' + <?php echo count($pasien_masuk); ?>);
        console.log('Jumlah px keluar: ' + <?php echo count($pasien_keluar); ?>);
        console.log('Data pasien masuk:', <?php echo json_encode($pasien_masuk); ?>);
        console.log('Data pasien keluar:', <?php echo json_encode($pasien_keluar); ?>);
    </script>
</body>

</html>
