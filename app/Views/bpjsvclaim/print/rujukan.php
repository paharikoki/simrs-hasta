<?php if ($code == 200) { ?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Surat Rujukan</title>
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
                    <div class="title">SURAT RUJUKAN</div>
                    <div class="subtitle"><?= METATITLE ?></div>
                </div>
            </div>
            <div class="col-30 no-surat">
                No. <?= $response['rujukan']['noRujukan'] ?> <br>
                <span style="font-size:13px; font-weight:normal;">
                    Tgl. <?= $response['rujukan']['tglSep'] ?>
                </span>
            </div>
        </div>
        <table>
            <tr>
                <td class="label">Kepada Yth</td>
                <td class="colon">:</td>
                <td><?= $response['rujukan']['namaPoliRujukan'] ?></td>
            </tr>
            <tr>
                <td class="label">Faskes Tujuan</td>
                <td class="colon">:</td>
                <td>
                    <?= $response['rujukan']['ppkDirujuk'] ?> -
                    <?= $response['rujukan']['namaPpkDirujuk'] ?>
                    (<?= $response['tambahan']['peserta']['status'] ?>)
                    <?= $response['rujukan']['namaTipeRujukan'] ?>
                </td>
            </tr>
            <tr>
                <td class="label">Jenis Pelayanan</td>
                <td class="colon">:</td>
                <td><?= ($response['rujukan']['jnsPelayanan'] == '1' ? 'Rawat Inap' : 'Rawat Jalan') ?></td>
            </tr>
        </table>
        <br>
        <div class="bold">Mohon Pemeriksaan dan Penanganan Lebih Lanjut :</div>
        <table style="margin-top:10px;">
            <tr>
                <td class="label">No. Kartu</td>
                <td class="colon">:</td>
                <td><?= $response['rujukan']['noKartu'] ?></td>
            </tr>
            <tr>
                <td class="label">Nama Peserta</td>
                <td class="colon">:</td>
                <td>
                    <?= $response['rujukan']['nama'] ?>
                    (<?= ($response['rujukan']['kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') ?>)
                </td>
            </tr>
            <tr>
                <td class="label">Tgl. Lahir</td>
                <td class="colon">:</td>
                <td><?= $response['rujukan']['tglLahir'] ?></td>
            </tr>
            <tr>
                <td class="label">Diagnosa</td>
                <td class="colon">:</td>
                <td>
                    <?= $response['rujukan']['diagRujukan'] ?> -
                    <?= $response['rujukan']['namaDiagRujukan'] ?>
                </td>
            </tr>
            <tr>
                <td class="label">Keterangan</td>
                <td class="colon">:</td>
                <td><?= $response['rujukan']['catatan'] ?></td>
            </tr>
        </table>
        <div class="row" style="margin-top:25px;">
            <div class="col-70 notes">
                <div>Demikian atas bantuannya, diucapkan banyak terima kasih.</div>
                <br>
                <div>
                    * Rujukan Berlaku Sampai Dengan <?= $response['rujukan']['tglRencanaKunjungan'] ?> <br>
                    * Tgl. Rencana Berkunjung <?= $response['rujukan']['tglRujukan'] ?>
                </div>
            </div>
            <div class="col-30 ttd">
                <div>Mengetahui DPJP,</div>
                <br><br><br>
                <div class="bold">....................................</div>
            </div>
        </div>
    </body>

    </html>
<?php } else {
    echo '<h1 style="text-align: center">' . $response . '</h1>';
} ?>