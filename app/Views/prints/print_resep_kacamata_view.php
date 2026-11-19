<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
  redirect()->to(base_url('rawatjalan'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
      redirect()->to(base_url('rawatjalan'));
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
      $nama_kamar =  $rpx[0]['namaklinik'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      $tgl_mrs = $rpx[0]['JAMREG'];
       
    } else {
      redirect()->to(base_url('rawatjalan'));
        exit();
    }
} 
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

  $idt = trim($this->request->getGet('idt'));
  $qr=  $this->db->query("SELECT *
		  FROM t_resep_kacamata
		  WHERE ID='".$idt."' limit 1");
  if ($qr->getNumRows() > 0 ) {
     
foreach ($qr->getResultArray() as $rdata2); 
      
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : '';
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : '';
$KDDOKTER=$rdata2['KDDOKTER'];
$TGL_RESEP=dateformatindo($rdata2['TGL_RESEP'],92);
$SPHD_JAUH_1= !empty($rdata2['SPHD_JAUH']) ? explode('#',$rdata2['SPHD_JAUH'])[0] : '';
$SPHD_JAUH_2= !empty($rdata2['SPHD_JAUH']) ? explode('#',$rdata2['SPHD_JAUH'])[1] : '';
$CYLD_JAUH_1= !empty($rdata2['CYLD_JAUH']) ? explode('#',$rdata2['CYLD_JAUH'])[0] : '';
$CYLD_JAUH_2= !empty($rdata2['CYLD_JAUH']) ? explode('#',$rdata2['CYLD_JAUH'])[1] : '';
$AXIS_JAUH_1= !empty($rdata2['CYLAXIS_JAUH']) ? explode('#',$rdata2['CYLAXIS_JAUH'])[0] : '';
$AXIS_JAUH_2= !empty($rdata2['CYLAXIS_JAUH']) ? explode('#',$rdata2['CYLAXIS_JAUH'])[1] : '';
$SPHD_DEKAT_1= !empty($rdata2['SPHD_DEKAT']) ? explode('#',$rdata2['SPHD_DEKAT'])[0] : '';
$SPHD_DEKAT_2= !empty($rdata2['SPHD_DEKAT']) ? explode('#',$rdata2['SPHD_DEKAT'])[1] : '';
$CYLD_DEKAT_1= !empty($rdata2['CYLD_DEKAT']) ? explode('#',$rdata2['CYLD_DEKAT'])[0] : '';
$CYLD_DEKAT_2= !empty($rdata2['CYLD_DEKAT']) ? explode('#',$rdata2['CYLD_DEKAT'])[1] : '';
$AXIS_DEKAT_1= !empty($rdata2['CYLAXIS_DEKAT']) ? explode('#',$rdata2['CYLAXIS_DEKAT'])[0] : '';
$AXIS_DEKAT_2= !empty($rdata2['CYLAXIS_DEKAT']) ? explode('#',$rdata2['CYLAXIS_DEKAT'])[1] : '';
$PRISMA_KANAN_1= !empty($rdata2['PRISMA_KANAN']) ? explode('#',$rdata2['PRISMA_KANAN'])[0] : '';    
$PRISMA_KANAN_2= !empty($rdata2['PRISMA_KANAN']) ? explode('#',$rdata2['PRISMA_KANAN'])[1] : '';
$PRISMA_KIRI_1= !empty($rdata2['PRISMA_KIRI']) ? explode('#',$rdata2['PRISMA_KIRI'])[0] : '';    
$PRISMA_KIRI_2= !empty($rdata2['PRISMA_KIRI']) ? explode('#',$rdata2['PRISMA_KIRI'])[1] : '';    
$CENTRA_JAUH = $rdata2['CENTRA_JAUH'];
$CENTRA_DEKAT = $rdata2['CENTRA_DEKAT'];
$JEMBATAN_HIDUNG = $rdata2['JEMBATAN_HIDUNG'];
$JEMBATAN_HIDUNG_UKURAN_1= !empty($rdata2['JEMBATAN_HIDUNG_UKURAN']) ? explode('#',$rdata2['JEMBATAN_HIDUNG_UKURAN'])[0] : '';    
$JEMBATAN_HIDUNG_UKURAN_2= !empty($rdata2['JEMBATAN_HIDUNG_UKURAN']) ? explode('#',$rdata2['JEMBATAN_HIDUNG_UKURAN'])[1] : '';    
$JEMBATAN_HIDUNG_UKURAN_3= !empty($rdata2['JEMBATAN_HIDUNG_UKURAN']) ? explode('#',$rdata2['JEMBATAN_HIDUNG_UKURAN'])[2] : '';
$LEBAR_HIDUNG = $rdata2['LEBAR_HIDUNG'];
$LEBAR_MUKA = $rdata2['LEBAR_MUKA'];
$GAIT = $rdata2['GAIT'];
$CONDONG = $rdata2['CONDONG'];
$JENIS_WARNA_KACA = $rdata2['JENIS_WARNA_KACA'];
$MODEL_REGANGAN = $rdata2['MODEL_REGANGAN'];
$CREATED_BY = $rdata2['CREATED_BY'];
$CREATED_DATE = $rdata2['CREATED_DATE'];

        
  
}  else {
    return redirect()->to(base_url());
    exit();
}
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_resep_kacamata set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where ID='".trim($this->request->getGet('idt'))."' limit 1"); 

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
<?php
} else {
echo '<body>';
}
?>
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
           <span class="font14" align="center"><strong><u>UKURAN KACAMATA<u></strong></span> 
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
			
<!-- <table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
  <tr>
    <td width="15%">Dokter</td>
    <td width="35%"><?php echo $this->simrs->get_nama_karyawan(@$KDDOKTER); ?></td>
    <td width="15%">Tanggal Resep</td>
    <td width="35%"><?php echo dateformatindo(@$TGL_RESEP,92); ?></td>
  </tr>
</table> -->
  <div align="center"><img src="<?=UPLOAD_URL?>images/asesmen/gambar_resep_kacamata.png" class="img-fluid" alt="kacamata" style="width: 50%"></div>

<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
<tr>
  <td width="50%" align="center">
     <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
        <tr>
          <td width="20%" rowspan="2">&nbsp;</td>
          <td width="25%" align="center">Sph</td>
          <td colspan="2" align="center">Cyl</td>
        </tr>
        <tr>
          <td width="25%" align="center">D</td>
          <td width="25%" align="center">D</td>
          <td width="30%" align="center">axis</td>
        </tr>
        <tr>
          <td width="20%">buat jauh</td>
          <td width="25%"><?php echo @$SPHD_JAUH_1; ?></td>
          <td width="25%"><?php echo @$CYLD_JAUH_1; ?></td>
          <td width="30%"><?php echo @$AXIS_JAUH_1. '<sup>o</sup>'; ?></td>
        </tr>
        <tr>
          <td width="20%">buat dekat</td>
          <td width="25%"><?php echo @$SPHD_DEKAT_1; ?></td>
          <td width="25%"><?php echo @$CYLD_DEKAT_1; ?></td>
          <td width="30%"><?php echo @$AXIS_DEKAT_1 .'<sup>o</sup>'; ?></td>
        </tr>
    </table>
    <table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
        <tr>
          <td width="20%">Prisma</td>
          <td width="80%"> gr. <?php echo @$PRISMA_KANAN_1; ?> <br> 
          bas <?php echo @$PRISMA_KANAN_2; ?>
          </td>
      
        </tr>
    </table>   
  </td>
  <td width="50%" align="center">
    <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
        <tr>
          <td width="20%" rowspan="2">&nbsp;</td>
          <td width="25%" align="center">Sph</td>
          <td colspan="2" align="center">Cyl</td>
        </tr>
        <tr>
          <td width="25%" align="center">D</td>
          <td width="25%" align="center">D</td>
          <td width="30%" align="center">axis</td>
        </tr>
        <tr>
          <td width="20%">buat jauh</td>
          <td width="25%"><?php echo @$SPHD_JAUH_2; ?></td>
          <td width="25%"><?php echo @$CYLD_JAUH_2; ?></td>
          <td width="30%"><?php echo @$AXIS_JAUH_2. '<sup>o</sup>'; ?></td>
        </tr>
        <tr>
          <td width="20%">buat dekat</td>
          <td width="25%"><?php echo @$SPHD_DEKAT_2; ?></td>
          <td width="25%"><?php echo @$CYLD_DEKAT_2; ?></td>
          <td width="30%"><?php echo @$AXIS_DEKAT_2. '<sup>o</sup>'; ?></td>
        </tr>
    </table>
    <table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
        <tr>
          <td width="20%">Prisma</td>
          <td width="80%"> gr. <?php echo @$PRISMA_KIRI_1; ?> <br>
  bas <?php echo @$PRISMA_KIRI_2; ?></td>
    
        </tr>
    </table>
  </td>
</tr>
</table>

<table class="table table-bordered table-hover" width="100%">
    <tr>
      <td width="15%">Jauhnya centra buat</td>
      <td width="85%"> jauh <?php echo @$CENTRA_JAUH.' mm'; ?> <br>
  dekat <?php echo @$CENTRA_DEKAT.' mm'; ?></td>

    </tr>
</table>
 <table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
    <tr>
      <td width="15%">Jembatan Hidung</td>
      <td width="85%"><?php echo @$JEMBATAN_HIDUNG .' mm '; 
      $_array_item = ['Supra Basalis'=>'1','Infra Basalis'=>'2']; 
      echo extract_radio_single_1( @$JEMBATAN_HIDUNG_UKURAN_1, $_array_item).', ';
     
      echo @$JEMBATAN_HIDUNG_UKURAN_2. ' mm ';  
      $_array_item = ['Pro Basalis'=>'1','Retro Basalis'=>'2']; 
       echo extract_radio_single_1( @$JEMBATAN_HIDUNG_UKURAN_3, $_array_item);
      ?></td>
    </tr>
</table>
 <table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
  <tr>
    <td width="15%">Lebarnya Hidung</td>
    <td width="35%"><?php echo @$LEBAR_HIDUNG.' mm'; ?></td>
    <td width="15%">Lebarnya muka</td>
    <td width="35%"><?php  echo @$LEBAR_MUKA.' mm'; ?></td>
  </tr>
  <tr>
    <td>Gait</td>
    <td><?php  echo @$GAIT.' mm'; ?></td>
    <td>Condongnya</td>
    <td><?php  echo @$CONDONG; ?></td>
  </tr>
  <tr>
    <td>Jenis dan warna kaca</td>
    <td><?php  echo @$JENIS_WARNA_KACA; ?></td>
    <td>Model Regangan</td>
    <td> <?php  echo @$MODEL_REGANGAN; ?></td>
  </tr>
</table>
   
				

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
        Kepanjen, <?=dateformatindo($TGL_RESEP,71)?><br>
        Dokter <br><br>
       <?=$this->simrs->dsp_ttd_large($KDDOKTER)?> <br><br>
        <?=$this->simrs->get_nama_karyawan($KDDOKTER)?>
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>
</table>				

</body>
</html>	