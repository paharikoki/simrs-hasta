<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Struk Antrian</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Courier New', monospace;
      font-size: 12px;
      background: #fff;
      color: #000;
    }

    @media print {
      body { background: none }
      @page {
        size: 58mm auto;
        margin: 0;
      }
    }

    .struk    { width: 58mm; padding: 6mm 4mm; }
    .center   { text-align: center; }
    .bold     { font-weight: bold; }
    .big      { font-size: 14px; font-weight: bold; }
    .xl       { font-size: 36px; font-weight: bold; letter-spacing: 3px; line-height: 1.1; }
    .muted    { color: #555; font-size: 11px; }
    .divider  { border: none; border-top: 1px dashed #999; margin: 5px 0; }
    .section  { margin: 5px 0; }
  </style>
</head>
<body onload="window.print()">

<?php
  $antrean  = $antrean ?? [];
  $nomor    = $antrean['ANTRIAN']          ?? '-';
  $channel  = $antrean['NAMACHANNEL'] ?? '';
  $estMulai = $antrean['ESTIMASI_MULAI']   ?? '';
  $estSelesai = $antrean['ESTIMASI_SELESAI'] ?? '';

  $now      = new DateTime();
  $hari     = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  $bulan    = ['','Januari','Februari','Maret','April','Mei','Juni',
               'Juli','Agustus','September','Oktober','November','Desember'];
  $tanggal  = $hari[(int)$now->format('w')] . ', ' .
              $now->format('j') . ' ' .
              $bulan[(int)$now->format('n')] . ' ' .
              $now->format('Y');

  // Hitung estimasi farmasi (+5 dan +15 menit dari estSelesai)
  $farmasiMulai = $farmasiSelesai = '';
  if ($estSelesai) {
    $base = DateTime::createFromFormat('H:i', $estSelesai);
    $start = clone $base; $start->modify('+5 minutes');
    $end   = clone $base; $end->modify('+15 minutes');
    $farmasiMulai   = $start->format('H:i');
    $farmasiSelesai = $end->format('H:i');
  }
?>

<div class="struk">

  <div class="center section">
    <div class="big">RS KHUSUS BEDAH</div>
    <div class="big">HASTA HUSADA</div>
  </div>

  <hr class="divider">

  <div class="center section">
    <?php if ($channel): ?>
      <div class="bold"><?= esc($channel) ?></div>
    <?php endif ?>
    <?php /* Tambah kolom poli jika ada di query */ ?>
  </div>

  <hr class="divider">

  <div class="center section">
    <div class="muted">Nomor Antrian</div>
    <div class="xl"><?= esc($nomor) ?></div>
  </div>

  <hr class="divider">

  <div class="center muted section"><?= $tanggal ?></div>

  <?php if ($estMulai): ?>
  <hr class="divider">
  <div class="section">
    <div class="bold center" style="font-size:11px; margin-bottom:3px;">
      Estimasi Waktu Pelayanan
    </div>
    <div class="muted">
      Pelayanan Dokter : <?= esc($estMulai) ?> - <?= esc($estSelesai) ?>
    </div>
    <?php if ($farmasiMulai): ?>
    <div class="muted">
      Farmasi/Lab/Radiologi : <?= $farmasiMulai ?> - <?= $farmasiSelesai ?>
    </div>
    <?php endif ?>
  </div>
  <?php endif ?>

  <hr class="divider">

  <div class="center muted section">
    <div>Harap menunggu nomor dipanggil</div>
    <div>di layar antrian</div>
  </div>

  <div class="btn-wrap">
    <button class="primary" onclick="window.print()">🖨️ Cetak</button>
    <button onclick="window.close()">✕ Tutup</button>
  </div>

</div>

</body>
</html>