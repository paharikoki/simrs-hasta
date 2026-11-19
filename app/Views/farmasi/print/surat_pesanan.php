<?php
use App\Libraries\Lsimrs;
$this->simrs = new Lsimrs();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Surat Pesanan</title>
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
      margin-bottom: 14px;
      border-collapse: collapse;
  }
  .info-table td {
      padding: 3px 4px;
      vertical-align: top;
      font-size: 11.5px;
  }
  .info-table td:first-child {
      width: 140px;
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

  /* Paragraph text */
  .paragraph {
      font-size: 11.5px;
      color: #333;
      margin-bottom: 10px;
  }

  /* Data table */
  .data-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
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

  /* Signature */
  .signature {
      margin-top: 30px;
      text-align: right;
      font-size: 11.5px;
  }
  .signature p { margin: 3px 0; }
  .signature .sign-space { margin: 20px 0 4px; }
  .signature .verified {
      color: #1a7a3c;
      font-weight: 700;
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

<button class="print-btn" onclick="window.print()">🖨️ Cetak Dokumen</button>

<div class="page">

    <div class="header">
        <img src="<?= UPLOAD_URL ?>images/logo/<?= LOGO_BESAR ?>" alt="Logo RS">
        <div class="header-info">
            <h1><?= METATITLE ?></h1>
            <p><?= CONTACT_ADDRESS ?></p>
            <p>
                Telp. <?= CONTACT_PHONE ?>
                <?php if (CONTACT_FAX != ''): ?> &nbsp;|&nbsp; Fax. <?= CONTACT_FAX ?><?php endif; ?>
                &nbsp;|&nbsp; Website: <?= WEBSITE ?>
            </p>
        </div>
    </div>

    <div class="doc-title">Surat Pesanan</div>

    <table class="info-table">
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

    <div class="section-label">Data Distributor</div>

    <table class="info-table">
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

    <div class="section-label">Daftar Barang yang Dipesan</div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:35%">Nama Produk</th>
                <th style="width:12%">Jumlah</th>
                <th style="width:20%">Bentuk Sediaan</th>
                <th style="width:28%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list_obat as $index => $item): ?>
            <tr>
                <td class="col-center"><?= $index + 1 ?></td>
                <td class="col-name"><?= $item['NAMA_BARANG'] ?></td>
                <td class="col-center"><?= numformat($item['JUMLAH']) ?></td>
                <td class="col-center"><?= $item['SATUAN_PESANAN'] ?></td>
                <td class="col-name"><?= $item['KETERANGAN'] ?? '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="paragraph">Produk tersebut akan dipergunakan untuk keperluan pelayanan kesehatan pasien.</p>

    <div class="signature">
        <p>Kabupaten Malang, <?= dateformatindo(date('Y-m-d'), 71) ?></p>
        <p><strong><?= METATITLE ?></strong></p>
        <p class="sign-space">
                <?=$this->simrs->dsp_ttd_large(540)?>
        </p>
        <p class="verified">✔ Terverifikasi oleh <br><?= $this->simrs->get_nama_karyawan(540) ?></p>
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