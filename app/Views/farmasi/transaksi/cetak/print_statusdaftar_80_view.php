<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Bukti Daftar Pasien</title>
   <style>
@page {
    size: 80mm auto; /* Lebar 80mm, tinggi otomatis */
    margin: 0;
}

@media print {
    body {
        font-family: """Courier New", monospace"";
        font-size: 13px;
        width: 80mm;
        margin: 0;
        padding: 0;
    }

    .no-print {
        display: none;
    }
}

body {
    font-family: "Courier New", monospace;
    font-size: 13px;
    width: 80mm;
    margin: 0;
    padding: 3px;
}

.center {
    text-align: center;
}

.right {
    text-align: right;
}

.line-top {
    border-top: 1px dashed #000;
    margin-top: 5px;
}

.padding-top {
    padding-top: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

td {
    vertical-align: top;
    word-break: break-word; /* Biar teks tidak melebar */
}

.table-header {
    border-top: 1px dashed #000;
    border-bottom: 1px dashed #000;
    margin: 5px 0;
}

.footer {
    padding-top: 15px;
}
</style>

</head>
<?php
 
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
   echo 'no data';
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        echo 'no data';
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
      $namapx = $rpx[0]['NAMA'];
      $idxdaftar = $rpx[0]['IDXDAFTAR'];
      $idxpasien =  $rpx[0]['IDXPASIEN'];
      $nomr= $rpx[0]['NOMR'];
      $umur_th = $rpx[0]['UMUR'];
      $umur_th_only = trim(substr($umur_th, 0, 3));
      $kdpoly = $rpx[0]['KDPOLY'];
      $namaklinik =  $rpx[0]['namaklinik'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];

      $hari = dateformatindo($rpx[0]['TGLREG'],13);
      $qj = $this->db->query("select IDDOKTER,KDPOLY,HARI,JAM_MULAI, JAM_SELESAI from m_jadwal_dokter where IDDOKTER='".$rpx[0]['KDDOKTER']."' AND HARI='".$hari."'  order by JAM_MULAI ASC limit 1");
      if ($qj->getNumRows() > 0 ) {
          $rj = $qj->getResultArray();
          $jampraktek = '( Jam : '.@$rj[0]['JAM_MULAI'].' )';
      } else {
          $jampraktek = '';
      }
       
    } else {
       echo 'no data';
        exit();
    }
} 

if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
  
?> 
<script>
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">
<?php
} else {
echo '<body>';
}
?>
    <div class="center">
        <strong><?=METATITLE?></strong><br>
        Telp: <?=CONTACT_PHONE?>
    </div>
    <hr>
   
    <div class="center">
        <strong>BUKTI PENDAFTARAN PASIEN</strong><br>
    <?=dateformatindo($rpx[0]['JAMREG'])?> <br><br>
</div>

   <strong><?= $namaklinik ?></strong> <br> 
   <?php echo $this->simrs->get_nama_karyawan($rpx[0]['KDDOKTER']); ?>  <?=$jampraktek?><br> <br>
    <div style="font-size: 16px;" class="center"> <strong><?=$rpx[0]['NO_ANTREAN']?></strong> </div> <br>
    No. RM : <?=$rpx[0]['NOMR']?> <br>
    Nama : <?=$rpx[0]['NAMA']?> <br>
    Cara Bayar : <?=$rpx[0]['carabayar']?>   <?php
		  if ($rpx[0]['NOKARTU']!='') :
		  echo '( '.$rpx[0]['NOKARTU'].' ) ';
		  endif;
		  ?><br>

    <div class="center line-top padding-top">
        <small style="padding-top: 10px;">Diserahkan ke Perawat <br>
          Kalau mau mengambil obat diserahkan ke Petugas Farmasi</small>
    </div> <br>
    <div style="font-size: 11px;"> <small>Petugas Pendaftaran : <?= $this->simrs->get_nama_karyawan($rpx[0]['CREATED_BY']) ?> </small></div><br>
  
        <div class="center">
            <small>*** Terima Kasih ***</small>
        </div>
    <div class="no-print center" style="margin-top: 20px;">
        <button onclick="window.print()">Cetak Ulang</button>
    </div>

   <script>
       $(window).on('unload', function() {
  window.opener.location.reload();
});
    </script>
</body>
</html>