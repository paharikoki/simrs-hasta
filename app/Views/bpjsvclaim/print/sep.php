<?php
if ($status == true) {
    require APPPATH . 'ThirdParty/qrcode/qrlib.php';
    $qr = new \QRcode();

    $codeContents = $data['peserta']['noMr']; // isi dengan URL atau teks yang ingin dibuat QR Code
    $forecolor = '0,0,0';
    $backcolor = '255,255,255';
    $tempDir = UPLOAD_PATH . 'images/';
    $fileName = 'esirs_qrcode_' . $data['peserta']['noMr'] . '.png';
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
        <title>Surat Eligibilitas Peserta</title>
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

            .prb {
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
                font-size: 12px;
                margin-top: 10px;
            }

            .notes ul {
                margin: 0;
                padding-left: 18px;
            }

            .ttd {
                text-align: center;
            }

            .ttd img {
                margin-top: 10px;
            }

            .print-info {
                text-align: right;
                font-size: 12px;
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
                    <div class="title">SURAT ELIGIBILITAS PESERTA</div>
                    <div class="subtitle"><?= METATITLE ?></div>
                </div>
            </div>
            <div class="col-30 prb">
                <?php if (!empty($data['pesertaEks']['informasi']['prolanisPRB'])) {
                    echo $data['pesertaEks']['informasi']['prolanisPRB'];
                } ?>
            </div>
        </div>

        <div class="row">
            <div class="col-50">
                <table>
                    <tr>
                        <td class="label">No.SEP</td>
                        <td class="colon">:</td>
                        <td><?= $data['noSep'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Tgl.SEP</td>
                        <td class="colon">:</td>
                        <td><?= $data['tglSep'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">No.Kartu</td>
                        <td class="colon">:</td>
                        <td><?= $data['peserta']['noKartu'] ?> (MR. <?= $data['peserta']['noMr'] ?>)</td>
                    </tr>
                    <tr>
                        <td class="label">Nama Peserta</td>
                        <td class="colon">:</td>
                        <td><?= $data['peserta']['nama'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Tgl.Lahir</td>
                        <td class="colon">:</td>
                        <td><?= $data['peserta']['tglLahir'] ?> &nbsp; Kelamin: <?= $data['peserta']['kelamin'] == 'P' ? 'Perempuan' : 'Laki-laki' ?></td>
                    </tr>
                    <tr>
                        <td class="label">No.Telepon</td>
                        <td class="colon">:</td>
                        <td><?= $data['pesertaEks']['mr']['noTelepon'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Sub/Spesialis</td>
                        <td class="colon">:</td>
                        <td><?= $data['poli'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Dokter</td>
                        <td class="colon">:</td>
                        <td><?= $data['dpjp']['nmDPJP'] == '' ? $data['kontrol']['nmDokter'] : $data['dpjp']['nmDPJP'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Faskes Perujuk</td>
                        <td class="colon">:</td>
                        <td><?= $data['rujukanEks']['rujukan']['provPerujuk']['nama'] ?? METATITLE ?></td>
                    </tr>
                    <tr>
                        <td class="label">Diagnosa Awal</td>
                        <td class="colon">:</td>
                        <td><?= $data['diagnosa'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Catatan</td>
                        <td class="colon">:</td>
                        <td><?= $data['catatan'] ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-50">
                <table>
                    <tr>
                        <td class="label">Peserta</td>
                        <td class="colon">:</td>
                        <td><?= $data['peserta']['jnsPeserta'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Jns.Rawat</td>
                        <td class="colon">:</td>
                        <td><?= $data['jnsPelayanan'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Jns.Kunjungan</td>
                        <td class="colon">:</td>
                        <td><?= $data['tujuanKunj']['nama'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Prosedur</td>
                        <td class="colon">:</td>
                        <td>- <?= $data['flagProcedure']['nama'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Poli Perujuk</td>
                        <td class="colon">:</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td class="label">Kls.Hak</td>
                        <td class="colon">:</td>
                        <td><?= $data['klsRawat']['klsRawatHak'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Kls.Rawat</td>
                        <td class="colon">:</td>
                        <td><?= $data['kelasRawat'] ?? '-' ?></td>
                    </tr>
                    <tr>
                        <td class="label">Penjamin</td>
                        <td class="colon">:</td>
                        <td><?= $data['penjamin'] ?? '-' ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="row" style="margin-top:15px;">
            <div class="col-70 notes">
                <ul>
                    <li>Saya menyetujui BPJS Kesehatan menggunakan informasi medis pasien untuk administrasi dan penjaminan pelayanan.</li>
                    <li>Saya menyatakan persetujuan pelayanan kesehatan yang diberikan oleh dokter/tenaga medis.</li>
                    <li>Saya mengetahui dan memahami informasi terkait SEP.</li>
                    <li>Persetujuan penggunaan data untuk koordinasi dengan penjamin terkait.</li>
                    <li>SEP ini sebagai bukti pelayanan yang sah.</li>
                </ul>
            </div>
            <div class="col-30 ttd">
                <div class="bold">Persetujuan <br>Pasien/Keluarga Pasien</div>
                <img src="<?= UPLOAD_URL ?>images/esirs_qrcode.png" width="120">
                <div><?= $data['peserta']['nama'] ?></div>
            </div>
        </div>
        <div class="print-info">
        </div>
    </body>

    </html>
<?php } else {
    echo '<h1 style="text-align: center">' . $message . '</h1>';
} ?>