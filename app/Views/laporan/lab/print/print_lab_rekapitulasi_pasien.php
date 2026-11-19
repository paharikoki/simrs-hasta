<?php
$grand_total = $grand_total ?? 0;
$grup = $grup ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Kunjungan Pasien Lab</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            margin: 10px 20px;
            color: #000;
        }
        .container { width: 100%; }

        #printhead table { width: 100%; border-collapse: collapse; }
        hr { border: none; border-top: 1px solid #666; margin: 4px 0 8px 0; }

        h3 {
            text-align: center;
            margin: 14px 0 2px 0;
            font-size: 14px;
        }
        .info-periode {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        table.rekap {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }
        table.rekap th,
        table.rekap td {
            border: 1px solid #000;
            padding: 3px 6px;
            vertical-align: middle;
        }
        table.rekap thead th {
            text-align: center;
            font-weight: bold;
        }
        .col-no     { width: 10%; text-align: center; }
        .col-uraian { width: 62%; }
        .col-jumlah { width: 28%; text-align: center; }

        tr.baris-header td { font-weight: bold; }
        tr.baris-total td  { font-weight: bold; }
        .text-right { text-align: right; }
        .no-detail  { text-align: right; }

        @media print {
            body { margin: 5px 15px; }
            @page { size: A4 portrait; margin: 1cm; }
        }
    </style>
</head>
<body>

<?php include (APPPATH . "Views/rm/print/head_print.php"); ?>

<div class="container">
    <h3>REKAPITULASI KUNJUNGAN PASIEN LABORATORIUM</h3>
    <p class="info-periode"><?= esc($periode ?? '-') ?></p>

    <table class="rekap">
        <thead>
            <tr>
                <th class="col-no">No.</th>
                <th class="col-uraian">Unit Kegiatan</th>
                <th class="col-jumlah">Jumlah</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($grup)): ?>
            <?php $no_unit = 0; ?>
            <?php foreach ($grup as $g): ?>
                <?php $no_unit++; ?>
                <tr class="baris-header">
                    <td class="col-no"><?= $no_unit ?></td>
                    <td class="col-uraian"><?= esc($g['nama_layanan']) ?></td>
                    <td class="col-jumlah"></td>
                </tr>
                <?php $no_detail = 0; ?>
                <?php foreach ($g['detail'] as $d): ?>
                    <?php $no_detail++; ?>
                    <tr>
                        <td class="no-detail"><?= $no_detail ?></td>
                        <td class="col-uraian"><?= esc($d['nama_unit']) ?></td>
                        <td class="col-jumlah"><?= number_format($d['jumlah']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="baris-total">
                    <td></td>
                    <td class="text-right">TOTAL</td>
                    <td class="col-jumlah"><?= number_format($g['total']) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="baris-total">
                <td></td>
                <td class="text-right">TOTAL KESELURUHAN</td>
                <td class="col-jumlah"><?= number_format($grand_total) ?></td>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="3" style="text-align:center; font-style:italic; padding:12px;">
                    Tidak ada data pada periode ini.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
window.print();
</script>
</body>
</html>
