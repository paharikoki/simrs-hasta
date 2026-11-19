<!DOCTYPE html>
<html>
<head>
  <title>Cetak Kwitansi</title>
  <style>
    @media print { .no-print { display: none; } }
    body { font-family: sans-serif; font-size: 13px; }
  </style>
</head>
<body>
 <i class="ri-test-tube-line"></i>
  <script>
    // Langsung panggil print begitu halaman terbuka
    window.onload = function () { window.print(); }
  </script>
</body>
</html>