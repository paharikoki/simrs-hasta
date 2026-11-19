<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

.page-header, .page-header-space {
  height: 170px;
}

.page-footer, .page-footer-space {
  height: 20px;

}

.page-footer {
  position: fixed;
  bottom: 0;
  width: 100%;
  border-top: 1px solid black; 
  
}

.page-header {
  position: fixed;
  top: 0mm;
  width: 100%;
   
}

.page {
  page-break-after: always;
}

@page {
    margin-top:7px;
    margin-left: 5px;
	margin-right: 7px;
}

@media print {
   thead {display: table-header-group;} 
   tfoot {display: table-footer-group;}
   
   button {display: none;}
   
   body {margin: 0;}
   
   
}
</style>
<?php 
$koderm = 'RM-14a'; 
if (strlen($this->request->getGet('ida'))>'9' OR ctype_digit($this->request->getGet('ida'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();

} else {

  $ida=trim($this->request->getGet('ida'));
  $qpx = $this->mranap->get_pasien_ranap($ida);
  if (count($qpx->getResult()) > 0 ) {
    $rpx = $qpx->getResult('array');
    $ida = $rpx[0]['ID_ADMISSION'];
    $idxdaftar = $idx =  $rpx[0]['IDXDAFTAR'];
    $idxpasien =  $rpx[0]['IDXPASIEN'];
    $namapx = $rpx[0]['namapasien'];
    $norawat = $rpx[0]['NORAWAT'];
    $nomr= $rpx[0]['NOMR'];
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
    } else {
      return redirect()->to(base_url('rawatinap'));
        exit();
    }
} 
?>
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">

<div class="page-header">


        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>FORM A. EVALUASI AWAL MPP<u></strong></span> 
    </td>
  </tr>
</table>   
<p>&nbsp;</p>  
  
</div>
	<table width="100%">
<thead>
		<tr>
			<td>
				<!--place holder for the fixed-position header-->
				<div class="page-header-space"></div>
			</td>
		</tr>
	</thead>

	<tbody>
		<tr>
			<td>  
			<div class="page">  
      <?php $qry2 = $this->mranap->get_evaluasi_mpp($idxdaftar," and CATATAN IS NULL"); 
      if ($qry2->getNumRows() > 0 ) :
      ?>
    <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
        <tbody>
          <tr>
          <th width="10%">Tanggal</th >
          <th  width="25%">Asesmen MPP</th >
          <th width="25%">Identifikasi Masalah & Kesempatan</th>
          <th width="25%">Perencanaan MPP</th>
          <th width="15%">Petugas</th>
          </tr>
          <?php   foreach ($qry2->getResultArray() as $rdata2) { ?> 
          <tr>
          <td valign="top"><?php echo dateformatindo($rdata2['TGL_INPUT'],92);?></td>
          <td valign="top"><? echo $rdata2['ASESMEN_MPP']; ?></td>
          <td valign="top"><? echo $rdata2['IDENTIFIKASI_MASALAH']; ?></td>
          <td valign="top"><? echo $rdata2['PERENCANAAN_MPP']; ?></td>
          <td valign="top">  <?php
            echo $this->simrs->dsp_ttd_small($rdata2['CREATED_BY']).'<br>';
            echo $this->simrs->get_nama_karyawan($rdata2['CREATED_BY']);
          ?></td>
          </tr>
          <?php } ?> 
        </tbody>
    </table>	
           <?php endif; ?> 

				
				
<p>&nbsp;</p>

				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
	</html>	