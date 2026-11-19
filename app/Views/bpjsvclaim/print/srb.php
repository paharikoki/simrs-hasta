<?php if ($code == 200) { ?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Surat Rujukan Balik</title>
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
                font-size: 16px;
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
                    <div class="title">SURAT RUJUKAN BALIK</div>
                    <div class="subtitle"><?= METATITLE ?></div>
                </div>
            </div>
            <div class="col-30 no-surat">
                No. SRB <?= $response['prb']['noSRB'] ?> <br>
                <span style="font-size:13px; font-weight:normal;">
                    Tgl. <?= $response['prb']['tglSRB'] ?>
                </span>
            </div>
        </div>
        <div class="row">
            <div class="col-50">
                <table>
                    <tr>
                        <td class="label">Kepada Yth</td>
                        <td class="colon">:</td>
                        <td>
                            <?= $response['prb']['peserta']['asalFaskes']['nama'] ?>
                            (<?= $response['prb']['peserta']['asalFaskes']['kode'] ?>)
                        </td>
                    </tr>
                </table>
                <br>
                <div class="bold">Mohon Pemeriksaan dan Penanganan Lebih Lanjut :</div>
                <table style="margin-top:10px;">
                    <tr>
                        <td class="label">No. Kartu</td>
                        <td class="colon">:</td>
                        <td><?= $response['prb']['peserta']['noKartu'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Nama Peserta</td>
                        <td class="colon">:</td>
                        <td>
                            <?= $response['prb']['peserta']['nama'] ?>
                            (<?= $response['prb']['peserta']['kelamin'] ?>)
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Tgl. Lahir</td>
                        <td class="colon">:</td>
                        <td><?= $response['prb']['peserta']['tglLahir'] ?></td>
                    </tr>
                    <tr>
                        <td class="label">Diagnosa</td>
                        <td class="colon">:</td>
                        <td><?= $diagnosa['nama'] ?> (<?= $diagnosa['kode'] ?>)</td>
                    </tr>
                    <tr>
                        <td class="label">Keterangan</td>
                        <td class="colon">:</td>
                        <td><?= $response['prb']['keterangan'] ?></td>
                    </tr>
                </table>
                <br>
                <div class="bold">Saran Pengelolaan Lanjutan di FKTP :</div>
                <div style="margin-top:5px;">
                    <?= $response['prb']['saran'] ?>
                </div>
            </div>
            <div class="col-50">
                <div class="bold">R/.</div>
                <table style="margin-top:10px;">
                    <?php $no = 0;
                    foreach ($response['prb']['obat']['obat'] as $obat) { ?>
                        <tr>
                            <td style="width:25px;"><?= ++$no ?>.</td>
                            <td style="width:80px;"><?= $obat['signa1'] ?>x<?= $obat['signa2'] ?></td>
                            <td><?= $obat['nmObat'] ?></td>
                            <td style="width:60px; text-align:right;"><?= $obat['jmlObat'] ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>

        </div>
        <div class="row" style="margin-top:25px;">
            <div class="col-70 notes">
                Demikian atas bantuannya, diucapkan banyak terima kasih.
            </div>
            <div class="col-30 ttd">
                <div>Mengetahui,</div>
                <br><br><br>
                <div class="bold">....................................</div>
            </div>
        </div>
    </body>

    </html>
<?php } else {
    echo '<h1 style="text-align: center">' . $response . '</h1>';
} ?>