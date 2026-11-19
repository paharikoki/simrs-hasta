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
?>
<html>
<head>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>
/* Printer stiker: 55mm x 22mm, satu stiker per halaman */
@page {
  size: 55mm 22mm landscape;
  margin: 0;
  padding: 0 !important;
}
* { box-sizing: border-box; }
body { margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; }

.stiker {
  width: 55mm;
  height: 22mm ;
  padding: 2mm 3mm;
  page-break-after: always;
  break-after: page;
  overflow: hidden;
}
.stiker:last-child { page-break-after: auto; break-after: auto; }

.stiker .head {
  display: flex;
  justify-content: space-between;
  font-size: 9px;
  border-bottom: 1px solid #000;
  padding-bottom: 1mm;
  margin-bottom: 1mm;
}
.stiker .head .shift { font-weight: bold; }
.stiker table { width: 100%; border-collapse: collapse; }
.stiker table td { font-size: 9px; padding: 0.3mm 0.5mm; vertical-align: top; line-height: 1.15; }
.stiker table td.lbl { width: 34%; }
.stiker .note { font-size: 8px; margin-top: 1mm; }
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
$kondisi = $knama = $knomr = $kruang = $waktu = ''; $addwhere = '';
$kjenis = '';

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

if ($rs->getNumRows() > 0) {
  foreach ($rs->getResultArray() as $row) {
      if ($row['JENIS_RAWAT'] == '4') {
        $qcek = $this->db->query("select TGL_KELUARRS,KELAS_RAWAT from t_history_ranap where IDXDAFTAR='" . $row['IDXDAFTAR'] . "' and (IDRUANG='" . $row['IDRUANG'] . "' and NOTT='" . $row['NOTT'] . "') and STATUSID=1 order by ID DESC LIMIT 1");
        $rcek = $qcek->getResultArray();
        $nama_ruang = @$row['namaruang'] . ' / ' . $row['NOTT'];
        $kelas_rawat = (trim(@$rcek[0]['KELAS_RAWAT']) != '') ? $this->mapp->get_kelas(@$rcek[0]['KELAS_RAWAT']) : '';
      } else {
        $qcek1 = $this->db->query("select KELUARPOLY,KELAS_RAWAT from t_pendaftaran where IDXDAFTAR='" . $row['IDXDAFTAR'] . "' and KDPOLY='" . $row['IDRUANG'] . "' and BATAL='0' order by IDXDAFTAR DESC LIMIT 1");
        $rcek1 = $qcek1->getResultArray();
        $nama_ruang = @$row['namaruang'];
        $kelas_rawat = (trim(@$rcek1[0]['KELAS_RAWAT']) != '') ? $this->mapp->get_kelas(@$rcek1[0]['KELAS_RAWAT']) : '';
      }

      $nama_shift = '';
      foreach ($_arr_shift as $key => $val) {
        if ($val == $row['SHIFT']) { $nama_shift = $key; break; }
      }
?>
<div class="stiker">
  <div class="head">
    <span><?=dateformatindo($row['TANGGAL'], 4)?></span>
    <span class="shift"><?=$nama_shift?></span>
  </div>
  <table>
    <tr><td class="lbl">RUANG</td><td>: <?=$nama_ruang?></td></tr>
    <tr><td class="lbl">NAMA</td><td>: <?=$row['namapasien']?></td></tr>
    <tr><td class="lbl">TGL LAHIR</td><td>: <?=dateformatindo($row['TGLLAHIR'], 8)?></td></tr>
    <tr><td class="lbl">NOMR</td><td>: <?=$row['NOMR']?></td></tr>
    <tr><td class="lbl">KELAS</td><td>: <?=$kelas_rawat?></td></tr>
    <tr><td class="lbl">DIET</td><td>: <?=$row['DIET']?></td></tr>
    <tr><td class="lbl">BENTUK</td><td>: <?=$row['BENTUK_MAKAN']?></td></tr>
  </table>
  <div class="note">Sebaiknya dikonsumsi sebelum pkl : <?=$row['WAKTU_MAKAN']?></div>
</div>
<?php
  }
}
?>

</body>
</html>
