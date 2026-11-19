<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Label 40x55 mm</title>
  <style>
    @page {
      size: 40mm 55mm; /* Lebar = 40mm, Tinggi = 55mm */
      margin: 0;
    }
    html, body {
      margin: 0;
      padding: 0;
    }
    .label {
      width: 40mm;
      height: 55mm;
      box-sizing: border-box;
      padding: 2mm;
      font-family: Arial, sans-serif;
      font-size: 2mm;
      line-height: 1.2;
    }
    .center { text-align: center; }
    .bold { font-weight: bold; }
    .header { font-size: 2.5mm; font-weight: bold; line-height: 1.1; }
    .subheader { font-size: 2.2mm; font-weight: bold; }
    .small { font-size: 1.8mm; }
    .divider { border-top: 0.2mm solid #000; margin: 1mm 0; }
    .patient-name { font-size: 3mm; font-weight: bold; text-align: center; margin: 0.5mm 0; }
    .medicine { font-size: 3mm; font-weight: bold; text-align: center; margin: 1mm 0; }
    .dosage { font-size: 2mm; font-weight: bold; text-align: center; margin-top: 1mm; }
    .warning {
      border: 0.2mm solid #000;
      padding: 0.6mm;
      font-size: 1.8mm;
      text-align: center;
      margin-top: 1mm;
    }
  </style>
</head>
<body>
  <div class="label">
    <div class="center header">INSTALASI FARMASI</div>
    <div class="center subheader">RSKB HASTA HUSADA</div>
    <div class="center small">JL BROMO 98 KEPANJEN</div>

    <div style="display:flex; justify-content:space-between; margin-top:1mm;">
      <div>
        <div class="small bold">NO REKAM MEDIS</div>
        <div class="bold">093935</div>
      </div>
      <div style="text-align:right;">
        <div class="small bold">TANGGAL LAHIR</div>
        <div class="bold">01 JAN 1982</div>
      </div>
    </div>

    <div class="patient-name">ZAITUL LAILA</div>
    <div class="divider"></div>

    <div style="display:flex; justify-content:space-between;">
      <div>
        <div class="small bold">TANGGAL RESEP</div>
        <div class="bold">25 AGT 2025</div>
      </div>
      <div style="text-align:right;">
        <div class="small bold">POLI / RUANG</div>
        <div class="bold">IPD</div>
      </div>
    </div>

    <div class="medicine">GABAPENTIN 300</div>

    <div class="small bold">EXPIRED</div>
    <div class="divider"></div>

    <div class="small bold">JUMLAH OBAT <span style="float:right;">1</span></div>

    <div class="dosage">
      1 X SEHARI 1 TABLET<br/>
      MALAM<br/>
      SESUDAH MAKAN
    </div>

    <div class="warning">
      OBAT INI TIDAK BOLEH DIBERIKAN<br/>
      TANPA RESEP DOKTER
    </div>
  </div>
</body>
</html>
