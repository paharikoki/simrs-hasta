<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.5;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: auto;
        }

        h2 {
            text-align: center;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        .info {
            margin-top: 20px;
        }

        .info td {
            border: none;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
        }

        .verified {
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">

        <table width="100%" border="0" class="font12" cellpadding="2" cellspacing="0">
            <thead valign="top">
                <tr>
                    <td width="10%" align="center" valign="middle"><img
                            src="<?= UPLOAD_URL ?>images/logo/<?= LOGO_BESAR ?>" height="60"></td>
                    <td width="30%" align="center" valign="middle">
                        <span class="font14"><strong><?= METATITLE ?></strong><br>
                            <span class="font11"><?= CONTACT_ADDRESS ?><br>
                                Telp. <?= CONTACT_PHONE ?> <?php if (CONTACT_FAX != ''): echo ', Fax. ' . CONTACT_FAX;
                                                            endif; ?><br>
                                Website : <?= WEBSITE ?></span>
                    </td>

                </tr>
            </thead>
        </table>
        <h2>Surat Pesanan</h2>

        <table class="info">
            <tr>
                <td>Nomor SP</td>
                <td>:</td>
                <td><?= $pesanan['KODE'] ?></td>
            </tr>
            <tr>
                <td>Tanggal SP</td>
                <td>:</td>
                <td><?= dateformatindo($pesanan['TANGGAL'], 71) ?></td>
            </tr>
        </table>

        <p>Mengajukan pesanan kepada:</p>
        <table class="info">
            <tr>
                <td>Nama Distributor</td>
                <td>:</td>
                <td><?= $pesanan['SUPPLIER'] ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><?= $pesanan['ALAMAT_SUPPLIER'] ?></td>
            </tr>
            <tr>
                <td>Nomor Telepon</td>
                <td>:</td>
                <td><?= $pesanan['TELEPON1_SUPPLIER'] ?></td>
            </tr>
        </table>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Bentuk Sediaan</th>
                <th>Keterangan</th>
            </tr>
            <?php foreach ($list_obat as $index => $item) { ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $item['NAMA_BARANG'] ?></td>
                    <td><?= numformat($item['JUMLAH']) ?></td>
                    <td><?= $item['SATUAN_PESANAN'] ?></td>
                    <td><?= $item['KETERANGAN'] ?? '-' ?></td>
                </tr>
            <?php } ?>
        </table>

        <p>Produk tersebut akan dipergunakan untuk:</p>


        <div class="footer">
            <p>Kabupaten Malang, <?= date('Y') ?></p>
            <p class="verified">✔ Verifikasi, </p>
            <p>Nama : </p>
            <p>SIPA</p>
        </div>
    </div>

</body>

</html>