<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Opname Barang</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        color: #1a1a1a;
        background: #f0f2f5;
    }

    .page {
        width: 210mm;
        min-height: 297mm;
        margin: 20px auto;
        background: #fff;
        padding: 20mm 18mm 16mm;
        box-shadow: 0 2px 16px rgba(0,0,0,0.12);
    }

    /* Header */
    .header {
        text-align: center;
        border-bottom: 2.5px solid #1a3c5e;
        padding-bottom: 10px;
        margin-bottom: 16px;
    }
    .header h1 {
        font-size: 15px;
        font-weight: 700;
        color: #1a3c5e;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .header p {
        font-size: 11px;
        color: #555;
        margin-top: 3px;
    }

    /* Info section */
    .info-table {
        width: 100%;
        margin-bottom: 18px;
        border-collapse: collapse;
    }
    .info-table td {
        padding: 3px 4px;
        vertical-align: top;
        font-size: 11.5px;
    }
    .info-table td:first-child {
        width: 120px;
        font-weight: 600;
        color: #333;
        white-space: nowrap;
    }
    .info-table td:nth-child(2) {
        width: 10px;
        color: #333;
    }
    .info-table td:last-child {
        color: #222;
    }

    /* Section label */
    .section-label {
        font-size: 11.5px;
        font-weight: 700;
        color: #1a3c5e;
        margin-bottom: 6px;
        padding: 4px 0;
        border-bottom: 1px solid #d0d8e4;
    }

    /* Data table */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
        font-size: 11px;
    }
    .data-table thead tr {
        background: #1a3c5e;
        color: #fff;
    }
    .data-table thead th {
        padding: 7px 8px;
        text-align: center;
        font-weight: 600;
        font-size: 10.5px;
        letter-spacing: 0.2px;
        border: 1px solid #15304e;
    }
    .data-table tbody tr:nth-child(odd)  { background: #fff; }
    .data-table tbody tr:nth-child(even) { background: #f4f7fa; }
    .data-table tbody tr:hover { background: #e8f0fb; }
    .data-table tbody td {
        padding: 6px 8px;
        border: 1px solid #d5dce8;
        vertical-align: middle;
    }
    .data-table .col-name   { text-align: left; }
    .data-table .col-center { text-align: center; }
    .data-table .col-right  { text-align: right; }

    /* Total row */
    .data-table tfoot tr {
        background: #e8f0fb;
    }
    .data-table tfoot td {
        padding: 7px 8px;
        border: 1px solid #afc0d8;
        font-weight: 700;
        font-size: 11.5px;
        color: #1a3c5e;
        border-top: 2px solid #1a3c5e;
    }

    /* Footer */
    .print-footer {
        margin-top: 20px;
        text-align: right;
        font-size: 9.5px;
        color: #999;
    }

    /* Print button */
    .print-btn {
        display: block;
        width: 210mm;
        margin: 0 auto 12px;
        padding: 10px;
        background: #1a3c5e;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        letter-spacing: 0.5px;
    }
    .print-btn:hover { background: #15304e; }

    @page {
        size: A4 portrait;
        margin: 0;
    }

    @media print {
        body { background: #fff; margin: 0; }
        .print-btn { display: none; }
        .page {
            margin: 0;
            box-shadow: none;
            width: 210mm;
            min-height: 297mm;
            padding: 12mm 14mm 10mm;
        }
    }
</style>
</head>
<body>
<?php
use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$lib = new Lfarmasi();
$helper = new BpjsHelper();
?>
<button class="print-btn" onclick="window.print()">🖨️ Cetak Dokumen</button>

<div class="page">

    <div class="header">
        <h1>Detail Opname Barang</h1>
        <p>RSK Bedah Hasta Husada &mdash; ESIRS</p>
    </div>

    <table class="info-table">
        <tr>
            <td>Depo / Gudang</td>
            <td>:</td>
            <td><?= $opname['NAMADEPO'] ?></td>
        </tr>
        <tr>
            <td>Tanggal Opname</td>
            <td>:</td>
            <td><?= dateformatindo($opname['TANGGAL_OPNAME'], 71) ?></td>
        </tr>
        <tr>
            <td>Keterangan</td>
            <td>:</td>
            <td><?= $opname['KETERANGAN'] ?></td>
        </tr>
    </table>

    <div class="section-label">Data Barang</div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:28%">Nama Barang</th>
                <th style="width:7%">Batch</th>
                <th style="width:8%">Stok Sistem</th>
                <th style="width:8%">Stok Fisik</th>
                <th style="width:9%">Selisih (+/-)</th>
                <th style="width:12%">Expired</th>
                <th style="width:10%">Alasan</th>
                <th style="width:9%">Sub Total Fisik</th>
                <th style="width:9%">Selisih Neto</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            $index = 0;
            $totalKurang = 0;
            $totalLebih = 0;
            foreach ($dataObat as $row) {
                if ((float) $row['SELISIH'] < 0) {
                    $totalKurang += abs((float) $row['SELISIH']);
                } else {
                    $totalLebih += (float) $row['SELISIH'];
                }
                $batch = $row['KODE'] . '' . (str_pad($row['NO'], 7, "0", STR_PAD_LEFT)); ?>
            <tr>
                <td class="col-name"><?= $row['NAMA_OBAT'] ?></td>
                <td class="col-center"><?= $batch ?></td>
                <td class="col-center"><?= $helper->formatAngka($row['STOK_SISTEM'], 3) ?></td>
                <td class="col-center"><?= $helper->formatAngka($row['STOK_AKTUAL'], 3) ?></td>
                <td class="col-center"><?= $helper->formatAngka($row['SELISIH'], 3) ?></td>
                <td class="col-name"><?= dateformatindo($row['EXPIRED_DATE'], 71) ?></td>
                <td class="col-name"><?= $lib->get_status_mutasi(['KATEGORI' => 'Penyesuaian'])[$row['STATUS_MUTASI']] ?></td>
                <td class="col-right"><?= $helper->formatAngka($row['SUB_TOTAL_AKTUAL']) ?></td>
                <td class="col-right"><?= $helper->formatAngka($row['SUB_TOTAL_SELISIH']) ?></td>
            </tr>
            <?php $index++; } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="col-right">Total</td>
                <td class="col-right">
                    <?= $helper->formatAngka($opname['TOTAL_AKTUAL']) ?>
                </td>
                <td class="col-right">
                    <?= $helper->formatAngka($opname['TOTAL_SELISIH']) ?>
                </td>
            </tr>
        </tfoot>
    </table>
    <p style="font-size: 10px; margin-top: 5px;">
        Selisih unit — Kurang: <strong><?= $helper->formatAngka($totalKurang, 3) ?></strong>,
        Lebih: <strong><?= $helper->formatAngka($totalLebih, 3) ?></strong>,
        Neto: <strong><?= $helper->formatAngka($totalLebih - $totalKurang, 3) ?></strong>
    </p>

    <div class="print-footer">
        Dicetak pada: <span id="print-date"></span> WIB
    </div>

</div>

<script>
    const now = new Date();
    const options = { day: '2-digit', month: 'long', year: 'numeric' };
    const date = now.toLocaleDateString('id-ID', options);
    const time = now.toTimeString().slice(0,5);
    document.getElementById('print-date').textContent = date + ', ' + time;
</script>

</body>
</html>
