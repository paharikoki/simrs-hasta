<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Surat Pesanan Pembelian</title>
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
      display: flex;
      align-items: center;
      border-bottom: 2.5px solid #1a3c5e;
      padding-bottom: 10px;
      margin-bottom: 16px;
  }
  .header img {
      width: 70px;
      height: 70px;
      object-fit: contain;
      margin-right: 16px;
  }
  .header-info {
      flex-grow: 1;
      text-align: center;
  }
  .header-info h1 {
      font-size: 15px;
      font-weight: 700;
      color: #1a3c5e;
      letter-spacing: 0.5px;
      text-transform: uppercase;
  }
  .header-info p {
      font-size: 11px;
      color: #555;
      margin-top: 3px;
  }

  /* Title */
  .doc-title {
      text-align: center;
      font-size: 13px;
      font-weight: 700;
      color: #1a3c5e;
      text-decoration: underline;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 16px;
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
      width: 130px;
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

  /* Notes */
  .notes-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 18px;
  }
  .notes-table td {
      padding: 3px 4px;
      font-size: 11.5px;
      vertical-align: top;
  }
  .notes-table td:first-child {
      width: 160px;
      font-weight: 600;
      color: #333;
      white-space: nowrap;
  }
  .notes-table td:nth-child(2) {
      width: 10px;
  }

  /* Signature */
  .signature {
      margin-top: 30px;
      text-align: right;
      font-size: 11.5px;
  }
  .signature p { margin: 2px 0; }
  .signature .sign-space { margin: 50px 0 4px; }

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

  @media print {
      body { background: #fff; }
      .print-btn { display: none; }
      .page {
          margin: 0;
          box-shadow: none;
          padding: 12mm 14mm 10mm;
      }
  }
</style>
</head>
<body>
<?php
use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<button class="print-btn" onclick="window.print()">🖨️ Cetak Dokumen</button>

<div class="page">

    <div class="header">
        <img src="<?= UPLOAD_URL ?>images/logo/logo_rs.png" alt="Logo RSHASTA">
        <div class="header-info">
            <h1>RSK Bedah Hasta Husada</h1>
            <p>JL. Bromo No. 98-100 Kepanjen Kab. Malang, 65163</p>
            <p>Telp: +628113785511 &nbsp;|&nbsp; Email: hasta.husada3507248@gmail.com</p>
        </div>
    </div>

    <div class="doc-title">Surat Pesanan Pembelian</div>

    <table class="info-table">
        <tr>
            <td>No. PO</td>
            <td>:</td>
            <td>PO/<?= date('Y') ?>/<?= strtoupper(uniqid()) ?></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?= dateformatindo(date('Y-m-d'), 71) ?></td>
        </tr>
        <tr>
            <td>Kepada Yth.</td>
            <td>:</td>
            <td>
                <?= $pembelian['NAMA_SUPPLIER'] ?><br>
                <?= $pembelian['ALAMAT'] ?><br>
                Telp: <?= $pembelian['NOTELP1'] ?>
            </td>
        </tr>
    </table>

    <div class="section-label">Daftar Barang yang Dipesan</div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:34%">Nama Obat</th>
                <th style="width:10%">Jumlah</th>
                <th style="width:10%">Satuan</th>
                <th style="width:18%">Harga</th>
                <th style="width:24%">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $grandTotal = 0;
            foreach ($listObat as $obat):
                $total = $obat['JUMLAH'] * $obat['HARGA'];
                $grandTotal += $total;
            ?>
            <tr>
                <td class="col-center"><?= $no++ ?></td>
                <td class="col-name"><?= $obat['NAMA_OBAT'] ?></td>
                <td class="col-center"><?= $obat['JUMLAH'] ?></td>
                <td class="col-center"><?= $obat['SATUAN'] ?? '-' ?></td>
                <td class="col-right"><?= $helper->formatAngka($obat['HARGA'], 3) ?></td>
                <td class="col-right"><?= $helper->formatAngka($total, 3) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="col-right">Grand Total</td>
                <td class="col-right"><?= $helper->formatAngka($grandTotal, 3) ?></td>
            </tr>
        </tfoot>
    </table>

    <table class="notes-table">
        <tr>
            <td>Tanggal Diperlukan</td>
            <td>:</td>
            <td>[Tanggal Kirim]</td>
        </tr>
        <tr>
            <td>Cara Pembayaran</td>
            <td>:</td>
            <td>Transfer / Termin 30 Hari</td>
        </tr>
        <tr>
            <td>Alamat Pengiriman</td>
            <td>:</td>
            <td>Alamat Penerima Barang</td>
        </tr>
    </table>

    <div class="signature">
        <p>Hormat Kami,</p>
        <p class="sign-space"></p>
        <p><strong>RSK Bedah Hasta Husada</strong></p>
    </div>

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