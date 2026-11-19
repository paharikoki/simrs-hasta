<?php
use App\Models\Mapp;
$this->mapp = new Mapp();

// Hitung total kolom
$totalUmum        = 0;
$totalJkn         = 0;
$totalSwasta      = 0;
$totalBpjsNakes   = 0;
$totalJasaRaharja = 0;
$totalAll         = 0;

if (!empty($data)) {
    foreach ($data as $row) {
        $totalUmum        += (int)($row['umum']         ?? 0);
        $totalJkn         += (int)($row['jkn']          ?? 0);
        $totalSwasta      += (int)($row['swasta']        ?? 0);
        $totalBpjsNakes   += (int)($row['bpjs_nakes']   ?? 0);
        $totalJasaRaharja += (int)($row['jasa_raharja']  ?? 0);
        $totalAll         += (int)($row['total']         ?? 0);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Per Cara Bayar</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            margin: 10px 20px;
            color: #000;
        }
        .container { width: 100%; }

        /* ---- Header kop surat ---- */
        #printhead table { width: 100%; border-collapse: collapse; }
        hr { border: none; border-top: 1px solid #666; margin: 4px 0 8px 0; }

        /* ---- Judul & info ---- */
        h3 {
            text-align: center;
            text-decoration: underline;
            margin: 6px 0 2px 0;
            font-size: 13px;
        }
        .info-periode {
            text-align: center;
            font-size: 11px;
            margin-bottom: 10px;
        }

        /* ---- Tabel Rekap ---- */
        table.rekap {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.rekap th,
        table.rekap td {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: center;
            vertical-align: middle;
        }
        table.rekap thead tr {
            background-color: #c8b896; /* tan/beige sesuai gambar */
            font-weight: bold;
        }
        table.rekap tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table.rekap tfoot tr {
            font-weight: bold;
            background-color: #e0d8cc;
        }
        .text-left  { text-align: left !important; }
        .text-right { text-align: right !important; }

        /* ---- Catatan kaki ---- */
        .note {
            font-size: 10px;
            font-style: italic;
            margin-top: 8px;
            color: #555;
        }

        @media print {
            body { margin: 5px 15px; }
            @page { size: A4 landscape; margin: 1cm; }
        }
    </style>
</head>
<body>

<?php include (APPPATH . "Views/rm/print/head_print.php"); ?>

<div class="container">
    <h3>Rekapitulasi Per Cara Bayar</h3>
    <p class="info-periode">
        Sumber : <?= esc($sumber ?? 'Rawat Jalan') ?> &nbsp;|&nbsp;
        Periode : <?= esc($periode ?? '-') ?>
    </p>

    <table class="rekap">
        <thead>
            <tr>
                <th rowspan="2" style="width:4%">No</th>
                <th rowspan="2" style="width:22%; text-align:left">
                    <?= ($sumber === 'Ranap') ? 'Nama Kamar' : 'Klinik' ?>
                </th>
                <th colspan="5">Cara Bayar</th>
                <th rowspan="2" style="width:8%">Total</th>
            </tr>
            <tr>
                <th style="width:10%">Umum</th>
                <th style="width:10%">JKN</th>
                <th style="width:14%">Asuransi Swasta</th>
                <th style="width:13%">BPJS Nakes</th>
                <th style="width:13%">Jasa Raharja</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data)): ?>
                <?php foreach ($data as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="text-left"><?= esc($row['nama_poli'] ?? '-') ?></td>
                    <td><?= number_format($row['umum']         ?? 0) ?></td>
                    <td><?= number_format($row['jkn']          ?? 0) ?></td>
                    <td><?= number_format($row['swasta']        ?? 0) ?></td>
                    <td><?= number_format($row['bpjs_nakes']   ?? 0) ?></td>
                    <td><?= number_format($row['jasa_raharja']  ?? 0) ?></td>
                    <td><strong><?= number_format($row['total'] ?? 0) ?></strong></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align:center; font-style:italic; padding:12px;">
                        Tidak ada data pada periode ini.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-left"><strong>TOTAL</strong></td>
                <td><?= number_format($totalUmum) ?></td>
                <td><?= number_format($totalJkn) ?></td>
                <td><?= number_format($totalSwasta) ?></td>
                <td><?= number_format($totalBpjsNakes) ?></td>
                <td><?= number_format($totalJasaRaharja) ?></td>
                <td><?= number_format($totalAll) ?></td>
            </tr>
        </tfoot>
    </table>

    <p class="note">
        * Asuransi Swasta mencakup semua cara bayar <em>selain</em>
        Umum, JKN / BPJS Kesehatan, BPJS Ketenagakerjaan / BPJS Nakes, dan Jasa Raharja.
    </p>
</div>

<script>
window.print();
</script>
</body>
</html>
