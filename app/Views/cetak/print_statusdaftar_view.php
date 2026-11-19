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
      
       
    } else {
       echo 'no data';
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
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
<?php
$data=array(); 
 include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
          &nbsp; &nbsp;
    </td>
 </tr>
<tr>
  <td align="center">
        <span class="font14" align="center"><strong><u>BUKTI PENDAFTARAN PASIEN RAWAT JALAN</strong><br />
       <?=METATITLE?></u></span> 
  </td>
</tr>
</table>   
<p>&nbsp;</p>  
</div>
<table width="100%">
<thead>
		<tr>
			<td>
				<div class="page-header-space"></div>
			</td>
		</tr>
</thead>
<tbody>
	<tr>
    <td>  
      <div class="page"> 
      <table width="100%" border="1" bordercolor="#666666" cellpadding="4" cellspacing="0" class="font11">
      <tr>
          <td width="20%" valign="top"><strong>NOMOR ANTREAN</strong></td>
          <td width="35%">: <span class="font14 bold"><?=$rpx[0]['NO_ANTREAN']?></span></td>
          <td width="20%" valign="top"><strong>NO RAWAT</strong></td>
          <td width="30%">:   <?=$rpx[0]['NORAWAT']?></td>
          </tr>
        <tr>
          <td width="20%" valign="top"><strong>TANGGAL</strong></td>
          <td width="35%">: <?=dateformatindo($rpx[0]['JAMREG'],9)?></td>
          <td width="15%"><strong>CARA BAYAR</strong></td>
          <td width="30%">:   <?=$carabayar?>
          <?php
		  if ($rpx[0]['NOKARTU']!='') :
		  echo '( '.$rpx[0]['NOKARTU'].' ) ';
		  endif;
		  ?>
        </td>
        </tr>
        <tr>
          <td width="20%" valign="top"><strong>KLINIK </strong></td>
          <td width="35%">:  
          <?=$namaklinik?>
          </td>
          <td width="15%"></td>
          <td width="30%">
        
          </td>
        </tr>
       
       
       </table>
        <br>
       <table width="100%" border="1" bordercolor="#666666" cellpadding="4" cellspacing="0" class="font11">
        <tr>
        <td width="20%" valign="top"><strong>DOKTER</strong> </td>
        <td width="35%" valign="bottom"> : <?php echo $this->simrs->get_nama_karyawan($rpx[0]['KDDOKTER']); ?></td>
        <td width="15%" valign="bottom"><strong>TENSI</strong></td>
        <td width="30%" valign="bottom">: ..................................................... mmHg</td>
        </tr>
        <tr>
        <td width="20%" valign="top"><strong>Dx MEDIS</strong></td>
        <td width="35%" valign="bottom">: </td>
        <td width="15%" valign="bottom"><strong>NADI</strong></td>
        <td width="30%" valign="bottom">: ..................................................... x/mnt</td>
        </tr>
        <tr>
        <td width="20%" valign="top"><strong>Dx KEPERAWATAN</strong></td>
        <td width="35%" valign="bottom">: </td>
        <td width="15%" valign="bottom"><strong>PERNAFASAN</strong></td>
        <td width="30%" valign="bottom">: ..................................................... x/mnt</td>
        </tr>
        <tr>
        <td width="20%" valign="top"><strong>INJEKSI</strong></td>
        <td width="35%" valign="bottom">: </td>
        <td width="15%" valign="bottom"><strong>BERAT BADAN</strong></td>
        <td width="30%" valign="bottom">: ..................................................... kg</td>
        </tr>
        <tr>
        <td width="20%" valign="top">&nbsp;</td>
        <td width="35%" valign="bottom">&nbsp;</td>
        <td width="15%" valign="bottom"><strong>TINGGI BADAN</strong></td>
        <td width="30%" valign="bottom">: ..................................................... cm</td>
        </tr>
    </table>
         <br>
          <table width="80%" border="0" align="center" cellpadding="0" cellspacing="0" class="font12">
          
            <tr valign="top">
            <td width="50%">
            
              </td>
            
              <td width="50%"><div align="center">Kepanjen, <?=dateformatindo($rpx[0]['TGLREG'],71)?>
                
                <br>Petugas Pendaftaran</div></td>
            </tr>
            <tr>
            <td width="50%" align="center">
                ID PASIEN<br>
                <img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="120"/>
              </td>
            
              <td><div align="center">
              <?=$this->simrs->dsp_ttd_large($rpx[0]['CREATED_BY'])?> <br> (<?=$this->simrs->get_nama_karyawan($rpx[0]['CREATED_BY'])?>)  </div>
            
            </td>
            </tr>
          </table>
          <br>
          <div class="font11"><strong>* BERSAMA NO URUT ANTRI PENDAFTARAN DIBERIKAN KE PERAWAT<br>
          * SETELAH SELESAI PELAYANAN DISERAHKAN KE INSTALASI FARMASI UNTUK PENGAMBILAN OBAT</strong><br>
        <?=METATITLE?> <?=curdate()?></em></div><br>
          <div class="font9"><em>dicetak oleh:<?=session()->get('nama');?> tgl. <?=datenow()?> </em></div>
      </div>
   
    </td>
	</tr>
</tbody>
</table>
</body>
</html>
