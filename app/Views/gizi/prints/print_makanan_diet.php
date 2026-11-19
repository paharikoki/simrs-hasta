<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Models\MGizi;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mpenunjang = new Mpenunjang();
$this->mgizi = new MGizi();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();

// ===== Ukuran kertas: f4 (215x330mm) atau a4 (210x297mm) =====
$print_type = $this->request->getGet('print') ?: 'f4';
$paper_size = ($print_type == 'a4') ? '210mm 297mm' : '215mm 330mm';
?>
<html>
<head>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>
@page {
  size: <?=$paper_size?>;
  margin: 8mm 5mm 8mm 5mm;
}
body { margin: 0; }

/* Kartu diet: pakai inline-block agar page-break lebih andal daripada <tr> */
.diet-wrap { width: 100%; font-size: 11px; }
.diet-card {
  display: inline-block;
  vertical-align: top;
  width: 32.5%;
  box-sizing: border-box;
  border: 1px solid #000;
  padding: 4px 6px;
  margin: 0 0 4px 0;
  page-break-inside: avoid;
  break-inside: avoid;
}
.diet-card table { width: 100%; border-collapse: collapse; }
.diet-card table td { padding: 1px 2px; vertical-align: top; font-size: 11px; }
.diet-card .lbl { width: 40%; }
.diet-card hr { margin: 3px 0; border: none; border-top: 1px dashed #999; }
.diet-card .footer-note { font-size: 10px; margin-top: 3px; }
</style>
</head>

<?php
if (isset($_GET['print'])) {
?>
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
  window.print();
  t = setTimeout("self.close()", lama);
}
</script>
<body OnLoad="Tutup()">
<?php
} else {
  echo '<body>';
}
?>

<?php
$data = array();
$i = 1;

$kondisi = $knama = $knomr = $kruang = $waktu = ''; $addwhere = '';
$masuk1 = $keluar1 = $kjenis = $limit = '';

if (trim($this->request->getGet('selruang')) != '') {
  $kruang = " and xx.IDRUANG='" . trim($this->request->getGet('selruang')) . "'";
}
if (trim($this->request->getGet('txtnama')) != '') {
  $knama = " and b.NAMA like '%" . trim($this->request->getGet('txtnama')) . "%'";
}
if (trim($this->request->getGet('txtno_RM')) != '') {
  $knomr = " and b.NOMR = '" . trim($this->request->getGet('txtno_RM')) . "'";
}

if ($this->request->getGet('cektgl') && trim($this->request->getGet('cektgl')) == 1) {
  $start = "'" . date('Y-m-d 00:00:00') . "'";
  $end   = "'" . date('Y-m-d 23:59:59') . "'";
  if ($this->request->getGet('txttgl1') && trim($this->request->getGet('txttgl1')) != '') {
    $start = "'" . date('Y-m-d 00:00:00', strtotime(trim($this->request->getGet('txttgl1')))) . "'";
  }
  if ($this->request->getGet('txttgl2') && $this->request->getGet('txttgl2') != '') {
    $end = "'" . date('Y-m-d 23:59:59', strtotime(trim($this->request->getGet('txttgl2')))) . "'";
  }
  $waktu = " AND (xx.TANGGAL between " . $start . " and " . $end . ")";
} else {
  $waktu = '';
}

$addwhere .= $knama . $knomr . $kruang . $waktu . $kjenis;

// Support parameter ids dari checkbox
$ids = $this->request->getGet('ids');
if ($ids && $ids != '') {
  $ids_arr = explode(',', $ids);
  $ids_str = implode(',', array_map('intval', $ids_arr));
  $addwhere = " and xx.ID IN (" . $ids_str . ")";
}

$rs = $this->mgizi->qprint_diet_makanan($addwhere);
$_arr_shift = $this->simrs->shift_jaga();
?>

<div id="docbody" class="diet-wrap">
<?php
if ($rs->getNumRows() > 0) {
  foreach ($rs->getResultArray() as $row) {
      if ($row['JENIS_RAWAT'] == '4') {
        $qcek = $this->db->query("select TGL_KELUARRS,KELAS_RAWAT from t_history_ranap where IDXDAFTAR='" . $row['IDXDAFTAR'] . "' and (IDRUANG='" . $row['IDRUANG'] . "' and NOTT='" . $row['NOTT'] . "') and STATUSID=1 order by ID DESC LIMIT 1");
        $rcek = $qcek->getResultArray();
        $nama_ruang = @$row['namaruang'] . ' / ' . $row['NOTT'];
        $kelas_rawat = (trim(@$rcek[0]['KELAS_RAWAT']) != '') ? $this->mapp->get_kelas(@$rcek[0]['KELAS_RAWAT']) : '';
        $tgl_keluar_rs = @$rcek[0]['TGL_KELUARRS'];
      } else {
        $qcek1 = $this->db->query("select KELUARPOLY,KELAS_RAWAT from t_pendaftaran where IDXDAFTAR='" . $row['IDXDAFTAR'] . "' and KDPOLY='" . $row['IDRUANG'] . "' and BATAL='0' order by IDXDAFTAR DESC LIMIT 1");
        $rcek1 = $qcek1->getResultArray();
        $nama_ruang = @$row['namaruang'];
        $kelas_rawat = (trim(@$rcek1[0]['KELAS_RAWAT']) != '') ? $this->mapp->get_kelas(@$rcek1[0]['KELAS_RAWAT']) : '';
        $tgl_keluar_rs = @$rcek1[0]['KELUARPOLY'];
      }

      $nama_shift = '';
      foreach ($_arr_shift as $key => $val) {
        if ($val == $row['SHIFT']) { $nama_shift = $key; break; }
      }
?>
  <div class="diet-card">
    <table>
      <tr>
        <td><?=dateformatindo($row['TANGGAL'], 4)?></td>
        <td align="right"><strong><?=$nama_shift?></strong></td>
      </tr>
    </table>
    <hr>
    <table>
      <tr><td class="lbl">RUANG</td><td>: <?=$nama_ruang?></td></tr>
      <tr><td class="lbl">TGL LAHIR</td><td>: <?=dateformatindo($row['TGLLAHIR'], 8)?></td></tr>
      <tr><td class="lbl">NAMA</td><td>: <?=$row['namapasien']?></td></tr>
      <tr><td class="lbl">NOMR</td><td>: <?=$row['NOMR']?></td></tr>
      <tr><td class="lbl">KELAS</td><td>: <?=$kelas_rawat?></td></tr>
      <tr><td class="lbl">DIET</td><td>: <?=$row['DIET']?></td></tr>
      <tr><td class="lbl">BENTUK MAKAN</td><td>: <?=$row['BENTUK_MAKAN']?></td></tr>
    </table>
    <div class="footer-note">Sebaiknya dikonsumsi sebelum pkl : <?=$row['WAKTU_MAKAN']?></div>
  </div>
<?php
      $i++;
  }
}
?>
</div>

</body>
</html>
