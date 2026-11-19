<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rincian Kunjungan Laboratorium</title>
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

        th {
            text-align: center;
            background: #eee
        }

        td:nth-child(1),
        td:nth-child(4),
        td:nth-child(5),
        td:nth-child(7),
        td:nth-child(10),
        td:nth-child(11) {
            text-align: center;
            white-space: nowrap
        }

        @media print {
            .no-print {
                display: none
            }
        }
    </style>
</head>

<body>
    <?php include APPPATH . 'Views/headprint_nolabel_view.php'; ?>
    <h3>RINCIAN KUNJUNGAN LABORATORIUM</h3>
    <p class="periode"><?= esc($periode) ?></p>
    <table class="data-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>No. Lab</th>
                <th>Nama Pasien</th>
                <th>Sex</th>
                <th>Umur</th>
                <th>Alamat</th>
                <th>No. RM</th>
                <th>Asal</th>
                <th>Dokter Pengirim</th>
                <th>Tanggal</th>
                <th>Cara Bayar</th>
            </tr>
        </thead>
        <tbody><?php foreach($rows as $i=>$x): ?><tr>
                <td><?= $i + 1 ?></td>
                <td><?= esc($x['no_lab'] ?? '') ?></td>
                <td><?= esc($x['nama_pasien'] ?? '') ?></td>
                <td><?= esc($x['sex'] ?? '') ?></td>
                <td><?= ($x['umur_tahun'] ?? 0) . ' th ' . ($x['umur_bulan'] ?? 0) . ' bl ' . ($x['umur_hari'] ?? 0) . ' hr' ?>
                </td>
                <td><?= esc($x['alamat'] ?? '') ?></td>
                <td><?= esc($x['nomr'] ?? '-') ?></td>
                <td><?= esc($x['asal'] ?? '-') ?></td>
                <td><?= esc($x['nama_dokter'] ?? '-') ?></td>
                <td><?= esc($x['tgl_pengambilan'] ?? '-') ?></td>
                <td><?= esc($x['nama_carabayar'] ?? '-') ?></td>
            </tr><?php endforeach; ?></tbody>
    </table>
    <script>
        window.print()
    </script>
</body>

</html>
