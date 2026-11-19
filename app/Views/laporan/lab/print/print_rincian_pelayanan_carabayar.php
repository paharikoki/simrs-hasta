<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rincian Pelayanan Per Cara Bayar</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm
        }

        body {
            font: 9px Arial;
            margin: 0
        }

        h3 {
            text-align: center;
            margin: 8px 0 2px;
            font-size: 14px
        }

        .periode {
            text-align: center;
            font-weight: bold;
            margin: 0 0 12px
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #333;
            padding: 3px 4px
        }

        table.data-table th {
            text-align: center;
            background: #eee
        }

        .carabayar {
            font-weight: bold;
            margin: 10px 0 4px
        }

        .num {
            text-align: right;
            white-space: nowrap
        }

        .ctr {
            text-align: center;
            white-space: nowrap
        }
    </style>
</head>

<body>
    <?php include APPPATH . 'Views/headprint_nolabel_view.php'; ?>
    <h3>RINCIAN PELAYANAN PER CARA BAYAR</h3>
    <p class="periode"><?= esc($periode) ?></p>
    <?php if (empty($grup)): ?>
    <p style="text-align:center">Tidak ada data</p>
    <?php endif; ?>
    <?php foreach ($grup as $nama_cb => $g): ?>
    <div class="carabayar"><?= esc($nama_cb) ?></div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:9%">Unit Kerja</th>
                <th style="width:10%">Tgl. Selesai</th>
                <th style="width:7%">No. RM</th>
                <th style="width:15%">Nama Pasien</th>
                <th style="width:14%">Alamat</th>
                <th style="width:18%">Nama Pelayanan</th>
                <th style="width:8%">Harga</th>
                <th style="width:4%">Jml.</th>
                <th style="width:6%">Diskon</th>
                <th style="width:9%">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($g['unit'] as $nama_unit => $u): ?>
            <?php foreach ($u['rows'] as $i => $x): ?>
            <tr>
                <td><?= $i === 0 ? esc($nama_unit) : '' ?></td>
                <td class="ctr"><?= esc($x['tgl_selesai']) ?></td>
                <td class="ctr"><?= esc($x['nomr'] ?? '') ?></td>
                <td><?= esc($x['nama_pasien'] ?? '') ?></td>
                <td><?= esc($x['alamat'] ?? '') ?></td>
                <td><?= esc($x['nama_pelayanan'] ?? '') ?></td>
                <td class="num"><?= number_format($x['harga'], 0, ',', '.') ?></td>
                <td class="ctr"><?= $x['qty'] ?></td>
                <td class="num"><?= number_format($x['diskon'], 0, ',', '.') ?></td>
                <td class="num"><?= number_format($x['total'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="9" class="num"><b>Sub Total <?= esc($nama_unit) ?></b></td>
                <td class="num"><b><?= number_format($u['subtotal'], 0, ',', '.') ?></b></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="9" class="num"><b>Total <?= esc($nama_cb) ?></b></td>
                <td class="num"><b><?= number_format($g['total'], 0, ',', '.') ?></b></td>
            </tr>
        </tbody>
    </table>
    <?php endforeach; ?>
    <?php if (!empty($grup)): ?>
    <table class="data-table" style="margin-top:8px">
        <tr>
            <td colspan="9" class="num" style="width:91%"><b>GRAND TOTAL</b></td>
            <td class="num"><b><?= number_format($grand_total, 0, ',', '.') ?></b></td>
        </tr>
    </table>
    <?php endif; ?>
    <script>
        window.print()
    </script>
</body>

</html>
