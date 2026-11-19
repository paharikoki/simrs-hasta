<?php if ($status == true) {
    require APPPATH . 'ThirdParty/qrcode/qrlib.php';
    $qr = new \QRcode();

    $codeContents = $data['kodeDokterPembuat']; // isi dengan URL atau teks yang ingin dibuat QR Code
    $forecolor = '0,0,0';
    $backcolor = '255,255,255';
    $tempDir = UPLOAD_PATH . 'images/';
    $fileName = 'esirs_qrcode_' . $data['kodeDokterPembuat'] . '.png';
    $logo = UPLOAD_PATH . 'images/logo.png';
    $pngAbsoluteFilePath = $tempDir . $fileName;

    if (file_exists($pngAbsoluteFilePath)) {
        unlink($pngAbsoluteFilePath);
    }

    $qr->png($codeContents,  $pngAbsoluteFilePath, "H", 6, 2, 0, $forecolor, $backcolor, $logo);
?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Surat Rencana Kontrol</title>
        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
                font-size: 14px;
                margin: 20px;
                color: #000;
            }

            .row {
                display: flex;
                width: 100%;
            }

            .col-70 {
                width: 70%;
            }

            .col-30 {
                width: 30%;
            }

            .col-50 {
                width: 50%;
            }

            .header {
                align-items: center;
                margin-bottom: 15px;
            }

            .header img {
                height: 50px;
                margin-right: 10px;
            }

            .title {
                font-size: 18px;
                font-weight: bold;
            }

            .subtitle {
                font-size: 14px;
            }

            .no-surat {
                text-align: right;
                font-size: 18px;
                font-weight: bold;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            td {
                padding: 3px 0;
                vertical-align: top;
            }

            td.label {
                width: 160px;
            }

            td.colon {
                width: 10px;
            }

            .notes {
                font-size: 13px;
                margin-top: 15px;
            }

            .ttd {
                text-align: center;
                margin-top: 10px;
            }

            .bold {
                font-weight: bold;
            }
        </style>
    </head>

    <body onload="window.print()">
        <div class="row header">
            <div class="col-70" style="display:flex; align-items:center;">
                <img src="<?= UPLOAD_URL ?>images/logo/BPJS_Kesehatan_logo.png" alt="Logo BPJS Kesehatan">
                <div>
                    <div class="title">SURAT RENCANA KONTROL</div>
                    <div class="subtitle"><?= METATITLE ?></div>
                </div>
            </div>
            <div class="col-30 no-surat">
                No. <?= $data['noSuratKontrol'] ?>
            </div>
        </div>
        <table>
            <tr>
                <td class="label">Kepada Yth</td>
                <td class="colon">:</td>
                <td><?= $data['namaDokter'] ?></td>
            </tr>
            <tr>
                <td class="label">Spesialis/Sub</td>
                <td class="colon">:</td>
                <td><?= $data['namaPoliTujuan'] ?></td>
            </tr>
        </table>
        <br>
        <div class="bold">Mohon Pemeriksaan dan Penanganan Lebih Lanjut :</div>
        <table style="margin-top:10px;">
            <tr>
                <td class="label">No. Kartu</td>
                <td class="colon">:</td>
                <td><?= $data['peserta']['noKartu'] ?></td>
            </tr>
            <tr>
                <td class="label">Nama Peserta</td>
                <td class="colon">:</td>
                <td><?= $data['peserta']['nama'] ?></td>
            </tr>
            <tr>
                <td class="label">Tgl. Lahir</td>
                <td class="colon">:</td>
                <td><?= $data['peserta']['tglLahir'] ?></td>
            </tr>
            <tr>
                <td class="label">Diagnosa</td>
                <td class="colon">:</td>
                <td><?= $data['sep']['diagnosa'] ?? '-' ?></td>
            </tr>
            <tr>
                <td class="label">Rencana Kontrol</td>
                <td class="colon">:</td>
                <td><?= $data['tglRencanaKontrol'] ?></td>
            </tr>
        </table>
        <div class="row" style="margin-top:25px;">
            <div class="col-70 notes">
                Demikian atas bantuannya, diucapkan banyak terima kasih.
            </div>
            <div class="col-30 ttd">
                <div>Mengetahui DPJP,</div>
                <img src="<?= UPLOAD_URL ?>images/esirs_qrcode.png" width="120">
                <div class="bold"><?= $data['namaDokterPembuat'] ?></div>
            </div>
        </div>
    </body>

    </html>
<?php } else {
    echo '<h1 style="text-align: center">' . $message . '</h1>';
} ?>