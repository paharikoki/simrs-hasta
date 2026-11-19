<?php 
use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->db = db_connect();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->mranap = new Mranap();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();

if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
      return redirect()->to(base_url('rawatinap'));
      exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
	  $khash=trim($this->request->getGet('khash'));
    $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $jk= $rpx[0]['JENISKELAMIN'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx[0]['KDRUJUK'];
		    $kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
		    $namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $rpx[0]['KDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $nokartu = $rpx[0]['NOKARTU'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx[0]['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx[0]['TGL_MASUKRS'];
        $titipan = $rpx[0]['IS_TITIPAN'];
        $kelas_asal = $rpx[0]['KELAS_ASAL'];
        $alamat = $rpx[0]['ALAMAT'];
        $idkecamatan = $rpx[0]['IDKECAMATAN'];
        $status_masuk = $rpx[0]['statusmasuk'];
        $status_keluar = $rpx[0]['statuskeluar'];
        $no_sep =  $rpx[0]['NOSEP'];
        $no_kartu =  $rpx[0]['NOKARTU'];

      $qdiag = $this->mranap->asmedis_ranap_for_sharing_data($idxpasien,$idxdaftar);
			$rdiag = $qdiag->getResultArray();
			$tb = @$rdiag[0]['TINGGI_BADAN'];
			$bb =  @$rdiag[0]['BERAT_BADAN'];

			$tgl_asesmen = 	dateformatindo(@$rdiag[0]['TANGGAL'],71);
		
			
    } else {
      return redirect()->to(base_url('rawatinap'));
      exit();
    }
} 

$delimiter_space = '&nbsp;  &nbsp; &nbsp; ';
if ($this->request->getGet('khash') && trim($this->request->getGet('khash'))!='') {
$q = $this->mrajal->terapi_obat1($idp,$idx,$khash);
$q1 = $this->mrajal->terapi_obat_racikan1($idp,$idx,$khash);
} else { $q = $this->mrajal->terapi_obat($idp,$idx);
$q1 = $this->mrajal->terapi_obat_racikan($idp,$idx);
}

foreach ($q->getResultArray() as $rd);
foreach ($q1->getResultArray() as $rd1);
$created_by =  (trim(@$rd['CREATED_BY'])!='')?@$rd['CREATED_BY']:@$rd1['CREATED_BY'];
$tgl_resep = 	(trim(@$rd['TGL_RESEP'])!='')?dateformatindo(@$rd['TGL_RESEP'],71):dateformatindo(@$rd1['TGL_RESEP'],71);
?> 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Eresep</title>
    <style>
  @page {
    size: 80mm auto; /* Lebar 80mm, tinggi otomatis */
    margin: 0;
}

@media print {
    body {
        font-family: """Courier New", monospace"";
        font-size: 12px;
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
    font-size: 12px;
    width: 80mm;
    margin: 0;
    padding: 3px;
}
    .center {
        text-align: center;
    }
    .line-top {
        border-top: 1px dashed #000;
        margin-top: 5px;
    }
    .padding-top {
        padding-top: 5px;
    }
    .right {
        text-align: right;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    td {
        vertical-align: top;
    }
    .table-header {
        border-top: 1px dashed #000;
        border-bottom: 1px dashed #000;
        margin: 5px 0;
    }
    .footer {
        padding-top: 30px;
    }
    </style>
</head>

<script>
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">

    <div class="center">
        <strong><?=METATITLE?></strong><br>
   <strong>ERESEP</strong>
       
    </div>
    <hr>
   
    <div class="center">
       
       Tgl Resep: <?= $tgl_resep ?><br>
      <?=$this->simrs->get_nama_karyawan($created_by)?> (NO SIP: <?=$this->mapp->get_sip_dokter($created_by)?>)
    </div>
   <table width="100%" class="font11" cellspacing="0" cellpadding="2" border="0">
         <?php
	  if ($q->getNumRows() > 0 ) {
      echo "<br> --------------------------------------";
      
      foreach ($q->getResultArray() as $row) {
		  //$row['CREATED_BY']
		  if (trim($row['NAMA_OBAT'])!='') :
      ?>
         <tr valign="top">
      <td>
     <!-- <p><strong class="font14">R/</strong>   <?=$row['NAMA_OBAT']?> | <?=$row['JUMLAH_HARI']?> X <?=$row['JUMLAH_DOSIS']?> | <?=$row['JUMLAH']?> |  <?=$row['SIGNA']?> |<?=$row['RUTE']?> | <?=$row['WAKTU']?> </p>-->
     
 <strong class="font14">R/</strong>   <?=$row['NAMA_OBAT']?>  NO. <?=number2roman($row['JUMLAH'])?> <br>
  <?=$delimiter_space?> S. <?=$row['SIGNA']?> <?=$row['RUTE']?> <?=$row['WAKTU']?> <br>
  
  ---------------------------------------
  


      <td>
      </tr>
      <?php endif; } } ?>
       <?php
	  if ($q1->getNumRows() > 0 ) {
      foreach ($q1->getResultArray() as $row1) {
		    if (trim($row1['NAMA_OBAT'])!='') :
      ?>
      <tr valign="top">
      <td>
 <strong class="font14">R/</strong>    <?php //echo nl2br(str_replace(['#'],[' + '],$row1['NAMA_OBAT']));
    $_nama_obat = explode('#', $row1['NAMA_OBAT']);
    $_dosis_obat = explode('#', $row1['JUMLAH_DOSIS']);
    $_satuan_obat = explode('#', $row1['CATATAN']);
   
   for ($i=0; $i < count($_nama_obat); $i++) {
   if ($i==0) {
     echo ' ';
   } else {
     echo $delimiter_space;
   }
   echo @$_nama_obat[$i].', '.@$_dosis_obat[$i].' '.@$_satuan_obat[$i].' <br> ';
   }
   echo $delimiter_space;
  ?> 
  
   <?=$row1['BENTUK_RACIKAN']?> NO. <?=number2roman($row1['JUMLAH'])?> <br>
    <?=$delimiter_space?> S. <?=$row1['SIGNA']?> 
  <br>
 
   ---------------------------------------


      <td>
      </tr>
      <?php endif; } } ?>
    </table>

   
     <p>
        No RM: <?=$nomr?><br>
        Nama: <?=$namapx?><br>
        Jenis Kelamin: <?=$jk == 'L' ? 'Laki-laki' : 'Perempuan'?><br>
        Alamat:<?=$rpx[0]['ALAMAT']?> <?=$rpx[0]['NAMAKECAMATAN']?><br>
        Tgl. Lahir: <?=dateformatindo($rpx[0]['TGLLAHIR'],71)?><br>
        Umur / TB / BB: <br>
        Kamar/ Kelas: <?=$namakamar?> / <?=$this->mapp->get_kelas($kelaskamar)?><br>
        Alergi: <?php echo $this->simrs->get_alergi($idp); ?><br>
        Cara Bayar: <?php
             echo $carabayar;
             if ($idcarabayar=='2') {
              echo '<br> NOSEP : '.$no_sep;
            }?><br>

    </p>
   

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