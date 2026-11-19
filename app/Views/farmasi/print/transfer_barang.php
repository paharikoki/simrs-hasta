<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pengajuan Permintaan Barang</title>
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
        width: calc(100% - 4mm);
        border-collapse: collapse;
        table-layout: fixed;
        margin: 0 4mm 10px 0;
        font-size: 11px;
    }
    .data-table thead tr {
        background: #1a3c5e;
        color: #fff;
    }
    .data-table thead th {
        padding: 5px 4px;
        text-align: center;
        font-weight: 600;
        font-size: 9px;
        line-height: 1.15;
        letter-spacing: 0;
        border: 1px solid #15304e;
        word-break: normal;
        overflow-wrap: normal;
    }
    .data-table tbody tr:nth-child(odd)  { background: #fff; }
    .data-table tbody tr:nth-child(even) { background: #f4f7fa; }
    .data-table tbody tr:hover { background: #e8f0fb; }
    .data-table tbody td {
        padding: 6px 8px;
        border: 1px solid #d5dce8;
        vertical-align: middle;
        overflow-wrap: anywhere;
        word-break: break-word;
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
        .data-table {
            width: calc(100% - 5mm);
            margin-right: 5mm;
            font-size: 10px;
        }
        .data-table thead th {
            font-size: 8px;
            padding-top: 4px;
            padding-bottom: 4px;
        }
        .data-table thead th,
        .data-table tbody td,
        .data-table tfoot td {
            padding-left: 5px;
            padding-right: 5px;
        }
    }
</style>
</head>
<body>
<?php
use App\Helpers\BpjsHelper;
use App\Libraries\Lsimrs;

$helper = new BpjsHelper();
$simrs = new Lsimrs();
?>
<button class="print-btn" onclick="window.print()">🖨️ Cetak Dokumen</button>

<div class="page">

    <div class="header">
        <h1>Detail Pengajuan Permintaan Barang</h1>
        <p>RSK Bedah Hasta Husada &mdash; ESIRS</p>
    </div>

    <table class="info-table">
        <tr>
            <td>No Trx Pengajuan</td>
            <td>:</td>
            <td><?= $permintaan[0]['KODE'] ?></td>
        </tr>
        <tr>
            <td>Unit Asal</td>
            <td>:</td>
            <td><?= $permintaan[0]['UNITASAL'] ?></td>
        </tr>
        <tr>
            <td>Unit Tujuan</td>
            <td>:</td>
            <td><?= $permintaan[0]['UNITTUJUAN'] ?></td>
        </tr>
        <tr>
            <td>Pembuat</td>
            <td>:</td>
            <td><?= $simrs->get_nama_karyawan($permintaan[0]['CREATED_BY']) ?></td>
        </tr>
        <tr>
            <td>Tanggal Dibuat</td>
            <td>:</td>
            <td><?= dateformatindo($permintaan[0]['CREATED_AT'], 92) ?></td>
        </tr>
        <tr>
            <td>Pemverif</td>
            <td>:</td>
            <td><?= $simrs->get_nama_karyawan($permintaan[0]['VALIDATED_BY']) ?></td>
        </tr>
        <tr>
            <td>Tanggal Diverif</td>
            <td>:</td>
            <td><?= empty($permintaan[0]['VALIDATED_AT']) ? '' : dateformatindo($permintaan[0]['VALIDATED_AT'], 92) ?></td>
        </tr>
        <tr>
            <td>Catatan</td>
            <td>:</td>
            <td><?= $permintaan[0]['CATATAN'] ?></td>
        </tr>
    </table>

    <div class="section-label">Data Barang</div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:8%">Kode</th>
                <th style="width:24%">Nama Barang</th>
                <th style="width:6%">Satuan</th>
                <th style="width:6%">Stok</th>
                <th style="width:7%">Jml Minta</th>
                <th style="width:8%">Jml Keluar</th>
                <th style="width:9%">Ket.</th>
                <th style="width:8%">Harga</th>
                <th style="width:9%">Subtotal</th>
                <th style="width:11%">Subtotal Keluar</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            $index = 0;
            foreach ($list_barang as $row) {
                $total += $row['TOTAL_MINTA'];
            ?>
            <tr>
                <td class="col-name"><?= $index + 1 ?>. </td>
                <td class="col-center"><?= $row['KODE_OBAT'] ?></td>
                <td class="col-name"><?= $row['NAMA_BARANG'] ?></td>
                <td class="col-center"><?= $row['SATUAN'] ?></td>
                <td class="col-right"><?= $helper->formatStok($row['STOK']) ?></td>
                <td class="col-center"><?= $helper->formatStok($row['JUMLAH_MINTA']) ?></td>
                <td class="col-center"><?= $helper->formatStok($row['JUMLAH_APPROVED']) ?></td>
                <td class="col-name"><?= $row['KETERANGAN'] ?></td>
                <td class="col-right"><?= $helper->formatRupiah($row['HARGA_BARANG']) ?></td>
                <td class="col-right"><?= $helper->formatRupiah($row['TOTAL_MINTA']) ?></td>
                <td class="col-right"><?= $helper->formatRupiah($row['TOTAL_APPROVED']) ?></td>
            </tr>
            <?php $index++; } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="9" class="col-right">Total</td>
                <td class="col-right">
                    <?= $permintaan[0]['TOTAL_MINTA'] ? $helper->formatRupiah($permintaan[0]['TOTAL_MINTA']) : $helper->formatRupiah($total) ?>
                </td>
                <td class="col-right">
                    <?= $helper->formatRupiah($permintaan[0]['TOTAL_APPROVED']) ?>
                </td>
            </tr>
        </tfoot>
    </table>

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
