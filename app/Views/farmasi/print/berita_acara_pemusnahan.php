<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Berita Acara Pemusnahan <?= esc($pemusnahan['NO_BERITA_ACARA'] ?: $pemusnahan['KODE_PEMUSNAHAN']) ?></title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      background: #eef1f5;
      color: #111;
      font: 11px Arial, sans-serif;
    }

    .print-btn {
      display: block;
      width: 210mm;
      margin: 10px auto;
      padding: 9px;
      border: 0;
      border-radius: 5px;
      background: #1a3c5e;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
    }

    .page {
      width: 210mm;
      min-height: 297mm;
      margin: 0 auto 20px;
      padding: 13mm 14mm 12mm;
      background: #fff;
      box-shadow: 0 2px 14px rgba(0, 0, 0, .13);
    }

    .letterhead {
      display: flex;
      align-items: center;
      gap: 12px;
      padding-bottom: 9px;
      border-bottom: 3px double #111;
    }

    .letterhead img {
      width: 68px;
      max-height: 68px;
      object-fit: contain;
    }

    .hospital {
      flex: 1;
      text-align: center;
    }

    .hospital h1 {
      margin: 0 0 4px;
      font-size: 17px;
      text-transform: uppercase;
    }

    .hospital p {
      margin: 2px 0;
      font-size: 9.5px;
    }

    .title {
      margin: 18px 0 2px;
      text-align: center;
      font-size: 14px;
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
    }

    .number {
      margin-bottom: 17px;
      text-align: center;
    }

    .opening {
      margin: 0 0 12px;
      line-height: 1.55;
      text-align: justify;
    }

    .info {
      width: 100%;
      margin-bottom: 14px;
      border-collapse: collapse;
    }

    .info td {
      padding: 2px 3px;
      vertical-align: top;
    }

    .info td:first-child {
      width: 135px;
      font-weight: bold;
    }

    .info td:nth-child(2) {
      width: 10px;
    }

    .data {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .data th {
      padding: 5px 3px;
      border: 1px solid #222;
      background: #e7edf4;
      font-size: 9px;
      text-align: center;
    }

    .data td {
      padding: 5px 4px;
      border: 1px solid #333;
      font-size: 9px;
      vertical-align: top;
      overflow-wrap: anywhere;
    }

    .center {
      text-align: center;
    }

    .right {
      text-align: right;
    }

    .data tfoot td {
      font-weight: bold;
      background: #f2f5f8;
    }

    .closing {
      margin-top: 14px;
      line-height: 1.55;
      text-align: justify;
    }

    .signatures {
      width: 100%;
      margin-top: 27px;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .signatures td {
      width: 25%;
      text-align: center;
      vertical-align: top;
    }

    .sign-space {
      height: 58px;
    }

    .name {
      display: inline-block;
      min-width: 125px;
      padding-top: 2px;
      border-top: 1px solid #111;
      font-weight: bold;
    }

    .status {
      margin-top: 12px;
      font-size: 9px;
      color: #555;
    }

    @page {
      size: A4 portrait;
      margin: 0;
    }

    @media print {
      body {
        background: #fff;
      }

      .print-btn {
        display: none;
      }

      .page {
        margin: 0;
        padding: 10mm 12mm;
        box-shadow: none;
      }

      thead {
        display: table-header-group;
      }

      tr {
        page-break-inside: avoid;
      }
    }
  </style>
</head>

<body>
  <?php

  use App\Helpers\BpjsHelper;

  $helper = new BpjsHelper(); ?>
  <button type="button" class="print-btn" onclick="window.print()">Cetak Berita Acara</button>
  <main class="page">
    <header class="letterhead">
      <img src="<?= UPLOAD_URL ?>images/logo/<?= LOGO_BESAR ?>" alt="Logo rumah sakit">
      <div class="hospital">
        <h1><?= esc(METATITLE) ?></h1>
        <p><?= esc(CONTACT_ADDRESS) ?></p>
        <p>Telp. <?= esc(CONTACT_PHONE) ?><?php if (CONTACT_FAX !== ''): ?> | Fax. <?= esc(CONTACT_FAX) ?><?php endif ?> | <?= esc(WEBSITE) ?></p>
      </div>
    </header>

    <div class="title">Berita Acara Pemusnahan Barang Farmasi</div>
    <div class="number">Nomor: <?= esc($pemusnahan['NO_BERITA_ACARA'] ?: '-') ?></div>

    <p class="opening">Pada tanggal <strong><?= dateformatindo($pemusnahan['TANGGAL_PEMUSNAHAN'], 71) ?></strong>, telah dilaksanakan pemusnahan barang farmasi berdasarkan hasil pemeriksaan dan persetujuan sesuai ketentuan yang berlaku, dengan rincian sebagai berikut:</p>

    <table class="info">
      <tr>
        <td>Kode Pemusnahan</td>
        <td>:</td>
        <td><?= esc($pemusnahan['KODE_PEMUSNAHAN']) ?></td>
      </tr>
      <tr>
        <td>Depo / Gudang</td>
        <td>:</td>
        <td><?= esc($pemusnahan['NAMADEPO'] ?: '-') ?></td>
      </tr>
      <tr>
        <td>Status Dokumen</td>
        <td>:</td>
        <td><?= esc(strtoupper($pemusnahan['STATUS'])) ?></td>
      </tr>
      <tr>
        <td>Keterangan</td>
        <td>:</td>
        <td><?= esc($pemusnahan['KETERANGAN'] ?: '-') ?></td>
      </tr>
      <tr>
        <td>Waktu Pelaksanaan</td>
        <td>:</td>
        <td><?= !empty($pemusnahan['EXECUTED_AT']) ? dateformatindo($pemusnahan['EXECUTED_AT'], 71) . ' ' . date('H:i', strtotime($pemusnahan['EXECUTED_AT'])) : '-' ?></td>
      </tr>
    </table>

    <table class="data">
      <thead>
        <tr>
          <th style="width:4%">No</th>
          <th style="width:10%">Kode</th>
          <th style="width:23%">Nama Barang</th>
          <th style="width:10%">Batch</th>
          <th style="width:10%">Expired</th>
          <th style="width:8%">Stok</th>
          <th style="width:8%">Jumlah</th>
          <th style="width:12%">Alasan</th>
          <th style="width:15%">Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($dataBarang as $index => $row): ?>
          <tr>
            <td class="center"><?= $index + 1 ?></td>
            <td><?= esc($row['KODE_OBAT'] ?: '-') ?></td>
            <td><?= esc($row['NAMA_BARANG'] ?: $row['BARANG_PROD']) ?></td>
            <td><?= esc($row['BATCH_FAKTUR'] ?: '-') ?></td>
            <td class="center"><?= !empty($row['EXPIRED_DATE']) ? dateformatindo($row['EXPIRED_DATE'], 71) : '-' ?></td>
            <td class="right"><?= $helper->formatAngka($row['STOK_SISTEM'], 3) ?></td>
            <td class="right"><?= $helper->formatAngka($row['JUMLAH'], 3) ?></td>
            <td><?= esc($row['ALASAN'] ?: '-') ?></td>
            <td><?= esc($row['KETERANGAN'] ?: '-') ?></td>
          </tr>
        <?php endforeach ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="6" class="right">Total Barang Dimusnahkan</td>
          <td class="right"><?= $helper->formatAngka($pemusnahan['TOTAL_QTY'], 3) ?></td>
          <td colspan="2"></td>
        </tr>
      </tfoot>
    </table>

    <p class="closing">Demikian berita acara ini dibuat dengan sebenarnya untuk digunakan sebagaimana mestinya. Seluruh barang tersebut telah dinyatakan tidak dapat digunakan dan dimusnahkan sesuai prosedur yang berlaku.</p>

    <table class="signatures">
      <tr>
        <td>Dibuat oleh,<div class="sign-space"></div><span class="name"><?= esc($namaPembuat ?: '-') ?></span></td>
        <td>Diajukan oleh,<div class="sign-space"></div><span class="name"><?= esc($namaPengaju ?: '-') ?></span></td>
        <td>Disetujui oleh,<div class="sign-space"></div><span class="name"><?= esc($namaValidator ?: '-') ?></span></td>
        <td>Dilaksanakan oleh,<div class="sign-space"></div><span class="name"><?= esc($namaPelaksana ?: '-') ?></span></td>
      </tr>
    </table>
    <div class="status">Dicetak pada <?= dateformatindo(date('Y-m-d'), 71) ?>, <?= date('H:i') ?> WIB</div>
  </main>
</body>

</html>
