<?php

use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->db = db_connect();

if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
  return redirect()->to(base_url('rawatjalan'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
  return redirect()->to(base_url('rawatjalan'));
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
      $tgl_mrs = $rpx[0]['JAMREG'];
			$tgl_lahir = $rpx[0]['TGLLAHIR'];
			$agama = $rpx[0]['AGAMA'];
			$alamat = $rpx[0]['ALAMAT'];
			$noktp = $rpx[0]['NOKTP'];
			
			$jenis_kelamin = $rpx[0]['JENISKELAMIN'];
    } else {
      return redirect()->to(base_url('rawatjalan'));
        exit();
    }
}
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

.page-header, .page-header-space {
 
  height: 140px;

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

@page {
  margin-top:7px;
  margin-left: 5px;
	margin-right: 7px; 
  size: portrait;
}



@page :first {
  margin-top:7px;
  margin-left: 5px;
	margin-right: 7px;
  size: portrait;
}


.page {
  page-break-after: always;
}

.page1 { width: 99.9%;  page-break-after: always; }

 @media print {
   thead {display: table-header-group;} 
   tfoot {display: table-footer-group;}
   
   button {display: none;}
   
   body {margin: 0;}
 
   
} 

</style>
<?php 


 $idt = trim($this->request->getGet('idt'));

 $qry2 = $this->mrajal->qskd_kematian($idxpasien,$idxdaftar);


$total_row = $qry2->getNumRows();
foreach ($qry2->getResultArray() as $rdata2);

$id = $rdata2['ID'];
$NOMER = $rdata2['NOMER'];
$STATUS_KEPENDUDUKAN =  $rdata2['STATUS_KEPENDUDUKAN'];
$TGL_MENINGGAL= $rdata2['TGL_MENINGGAL'];	
$UMUR_MENINGGAL =  $rdata2['UMUR_MENINGGAL'];
$LAHIR_MATI =  $rdata2['LAHIR_MATI'];
$MENINGGAL_WANITA =  $rdata2['MENINGGAL_WANITA'];
$LAMA_DIRAWAT =  $rdata2['LAMA_DIRAWAT'];
$DOA =  $rdata2['DOA'];
$TEMPAT_MENINGGAL =  $rdata2['TEMPAT_MENINGGAL'];
$DASAR_DIAGNOSA =  $rdata2['DASAR_DIAGNOSA'];
$KELOMPOK_PENYEBAB_KEMATIAN =  $rdata2['KELOMPOK_PENYEBAB_KEMATIAN'];
$PENYEBAB_KEMATIAN =  $rdata2['PENYEBAB_KEMATIAN'];
if (trim($PENYEBAB_KEMATIAN)!='') {
	$penyebab_kematian = explode('#', $PENYEBAB_KEMATIAN);
} else {
	$penyebab_kematian = '';
}
$SELANG_WAKTU =  $rdata2['SELANG_WAKTU'];
if (trim($SELANG_WAKTU)!='') {
	$selang_waktu = explode('#', $SELANG_WAKTU);
} else {
	$selang_waktu = '';
}
$ICD_CODE =  $rdata2['ICD_CODE'];

if (trim($ICD_CODE)!='') {
	$icd_code = explode('#',$ICD_CODE);
} else {
	$icd_code = '';
}
$PENYAKIT_LAIN =  $rdata2['PENYAKIT_LAIN'];
$SELANG_WAKTU_LAIN =  $rdata2['SELANG_WAKTU_LAIN'];
$ICD_CODE_LAIN =  $rdata2['ICD_CODE_LAIN'];
$PENYEBAB_UTAMA_BAYI =  $rdata2['PENYEBAB_UTAMA_BAYI'];
$WAKTU_UTAMA_BAYI =  $rdata2['WAKTU_UTAMA_BAYI'];
$ICD_UTAMA_BAYI =  $rdata2['ICD_UTAMA_BAYI'];
$PENYEBAB_LAIN_BAYI =  $rdata2['PENYEBAB_LAIN_BAYI'];
$WAKTU_LAIN_BAYI =  $rdata2['WAKTU_LAIN_BAYI'];
$ICD_LAIN_BAYI =  $rdata2['ICD_LAIN_BAYI'];
$PENYEBAB_UTAMA_IBU =  $rdata2['PENYEBAB_UTAMA_IBU'];
$WAKTU_UTAMA_IBU =  $rdata2['WAKTU_UTAMA_IBU'];
$ICD_UTAMA_IBU =  $rdata2['ICD_UTAMA_IBU'];
$PENYEBAB_LAIN_IBU =  $rdata2['PENYEBAB_LAIN_IBU'];
$WAKTU_LAIN_IBU =  $rdata2['WAKTU_LAIN_IBU'];
$ICD_LAIN_IBU =  $rdata2['ICD_LAIN_IBU'];
$FUCOD =  $rdata2['FUCOD'];
$ICD_FUCOD =  $rdata2['ICD_FUCOD'];
$PIHAK_YANG_MENERIMA =  $rdata2['PIHAK_YANG_MENERIMA'];
$HUBUNGAN_DENGAN_JENAZAH =  $rdata2['HUBUNGAN_DENGAN_JENAZAH'];
$KDDOKTER =  $rdata2['KDDOKTER'];
$CREATED_BY =  $rdata2['CREATED_BY'];	
$CREATED_DATE =  $rdata2['CREATED_DATE'];

if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_skd_kematian set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where ID='".$id."' limit 1"); 

?> 
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body class="font12"  OnLoad="Tutup()">
<?php
} else {
echo '<body class="font12" >';
}
?>
<div class="page-header">


        
<?php include APPPATH.'Views/headprint_nolabel_view.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
   
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>SURAT KETERANGAN KEMATIAN</u></strong><br>
           RSKBHH / SKM / <?=str_pad($NOMER, 3, "0", STR_PAD_LEFT)?> / <?=number2roman(date('m',strtotime($TGL_MENINGGAL)))?> / <?=date('Y',strtotime($TGL_MENINGGAL))?>
          </span> 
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
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
	<tr>
	  <td colspan="4"><strong>IDENTITAS JENAZAH</strong></td>
	</tr>
	<tr>
		<td width="15%">No. Rekam Medis</td>
		<td width="35%"><?=$nomr?></td>
		<td width="15%">NIK</td>
		<td width="35%"><?=@$noktp?>
		</td>
	</tr>
	<tr>
		<td width="15%">Nama Lengkap</td>
		<td width="35%"><?=$namapx?></td>
		<td width="15%">Jenis Kelamin</td>
		<td width="35%"><?=get_jenis_kelamin($jenis_kelamin)?>
		</td>
	</tr>
	<tr>
		<td width="15%">Tanggal Lahir</td>
		<td width="35%"> <?=dateformatindo($tgl_lahir,71)?></td>
		<td width="15%">Agama</td>
		<td width="35%"><?=get_agama($agama)?>
		</td>
	</tr>
	<tr>
		<td width="15%">Alamat Tempat Tinggal</td>
		<td colspan="3"><?=$alamat?> <?=$rpx[0]['NAMAKECAMATAN']?><br>
			
		</td>
	</tr>
	<tr>
		<td width="15%">Status Kependudukan</td>
		<td colspan="3"> <?php 
		$array_item = ['Penduduk Tetap'=>'1','Bukan Penduduk Tetap'=>'2'];
		echo extract_radio_single_1(@$STATUS_KEPENDUDUKAN, $array_item);
		
		?></td>
	</tr>
</table>
<p class="bold" align="center"> ---------- YANG BERSANGKUTAN DINYATAKAN TELAH MENINGGAL DUNIA ---------- </p>
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr>
    
    <td width="15%">Waktu Meninggal</td>
    <td colspan="3"><?php echo dateformatindo(@$TGL_MENINGGAL); ?> </td>
  </tr>
  <tr>
    <td width="15%">Umur Saat Meninggal</td>
    <td width="35%"><?php echo @$UMUR_MENINGGAL; ?></td>
    <td width="15%">Lahir Mati</td>
    <td width="35%"><?=yesno_1(@$LAHIR_MATI)?></td>
  </tr>
    <tr>
    <td>Bila yang meninggal wanita umur 10-59 tahun, Almarhumah dalam keadaan</td>
    <td> <?php 
			$array_item = ['Hamil'=>'1','Bersalin'=>'2','Nifas (masa sampai 2 bln setelah bersalin/abortus)'=>'3','Lainnya'=>'4'];
		echo extract_radio_with_text(@$MENINGGAL_WANITA, $array_item);
		?></td>
    <td>Lama dirawat di Rumah Sakit</td>
    <td><?php echo @$LAMA_DIRAWAT; ?> </td>
  </tr>
	</tr>
    <tr>
    <td>DOA</td>
    <td> <?=yesno_1(@$DOA)?></td>
    <td>Tempat Meninggal</td>
    <td><?php		$array_item = ['Rumah Sakit'=>'1','Rumah Bersalin'=>'2','Puskesmas'=>'3','Rumah Tinggal'=>'4','Lainnya (Termasuk meninggal di perjalanan/DOA)'=>'5'];
			echo extract_radio_with_text(@$TEMPAT_MENINGGAL, $array_item); ?></td>
  </tr>
</table>

 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
	<tr>
	  <td colspan="4"><strong>PENYEBAB KEMATIAN</strong></td>
	</tr>
	<tr>
		<td width="15%">Dasar Diagnosa</td>
		<td width="35%"><?php		$array_item = ['Rekam Medis'=>'1','Pemeriksaan Luar Jenazah'=>'2','Autopsi Forensik'=>'3','Autopsi Verbal'=>'4',
'Pemeriksaan Luar Jenazah'=>'5','Surat Keterangan Lainnya'=>'6'];
		echo extract_checkbox_val(@$DASAR_DIAGNOSA,$array_item);?> </td>
		<td width="15%">Kelompok Penyebab Kematian ( PENYAKIT / GANGGUAN ) </td>
		<td width="35%">
		<?php		$array_item = ['Penyakit khusus'=>'1','Cedera kecelakaan lalu lintas'=>'2','Penyakit menular'=>'3','Cedera kecelakaan kerja'=>'4',
		'Penyakit tidak menular'=>'5','Gangguan perinatal (0-6 hari)'=>'6','Gangguan maternal (kehamilan/persalinan/nifas)'=>'7','Cedera lainnya'=>'8'];
		echo extract_radio_with_text(@$KELOMPOK_PENYEBAB_KEMATIAN, $array_item); ?>  </td>
	</tr>
</table>
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
	<tr>
		<td width="5%">A.</td>
		<td width="45%"> Kematian 7 (tujuh) hari ke atas</td>
		<td width="25%">Selang waktu mulai terjadinya penyakit sampai meninggal</td>
		<td width="25%">ICD Code</td>
	</tr>
	<tr>
		<td>I</td>
		<td>Penyebab Kematian</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td>a)</td>
		<td><?php echo @$penyebab_kematian[0]; ?></td>
		<td><?php echo @$selang_waktu[0]; ?></td>
		<td><?php echo @$icd_code[0]; ?></td>
	</tr>
	<tr>
		<td>b)</td>
		<td><?php echo @$penyebab_kematian[1]; ?></td>
		<td><?php echo @$selang_waktu[1];?></td>
		<td><?php echo @$icd_code[1]; ?></td>
	</tr>
	<tr>
		<td>c)</td>
		<td><?php echo @$penyebab_kematian[2]; ?></td>
		<td><?php echo @$selang_waktu[2]; ?></td>
		<td><?php echo @$icd_code[2]; ?></td>
	</tr>
	<tr>
		<td>d)</td>
		<td><?php echo @$penyebab_kematian[3]; ?></td>
		<td><?php echo @$selang_waktu[3]; ?></td>
		<td><?php echo @$icd_code[3]; ?></td>
	</tr>
	<tr>
		<td>II</td>
		<td>Penyakit/kondisi lain yang berkontribusi namun dak berhubungan dengan I ( a - d ) : <br>
				<?php echo @$PENYAKIT_LAIN; ?>
		</td>
		<td><br><?php echo @$SELANG_WAKTU_LAIN; ?></td>
		<td><br><?php echo @$ICD_CODE_LAIN; ?></td>
	</tr>
	<tr>
		<td>B</td>
		<td>Kematian 0-6 hari, termasuk lahir mati</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td>a)</td>
		<td>Penyebab Utama Bayi : <br>
	<?php echo @$PENYEBAB_UTAMA_BAYI; ?>
		</td>
		<td><br><?php echo @$WAKTU_UTAMA_BAYI; ?></td>
		<td><br><?php echo @$ICD_UTAMA_BAYI; ?></td>
	</tr>
	<tr>
		<td>b)</td>
		<td>Penyebab Lain Bayi : <br> <?php echo @$PENYEBAB_LAIN_BAYI; ?></td>
		<td><br> <?php echo @$WAKTU_LAIN_BAYI; ?></td>
		<td><br> <?php echo @$ICD_LAIN_BAYI; ?></td>
	</tr>
	<tr>
		<td>c)</td>
		<td>Penyebab Utama Ibu : <br> <?php echo @$PENYEBAB_UTAMA_IBU; ?></td>
		<td><br><?php echo @$WAKTU_UTAMA_IBU; ?></td>
		<td><br><?php echo @$ICD_UTAMA_IBU; ?></td>
	</tr>
	<tr>
		<td>d)</td>
		<td>Penyebab Lain Ibu : <br> <?php echo @$PENYEBAB_LAIN_IBU; ?></td>
		<td><br><?php echo @$WAKTU_LAIN_IBU; ?></td>
		<td><br><?php echo @$ICD_LAIN_IBU; ?></td>
	</tr>
	
</table> <br>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
	<tr>
		<td width="15%">FUCoD</td>
		<td width="35%"><?php echo @$FUCOD; ?></td>
		<td width="15%">ICD Code FUCoD</td>
		<td width="35%"><?php echo @$ICD_FUCOD; ?></td>
	</tr>
	
	
</table>	

<br><br>

<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
         <td width="30%" align="center">
        <br>Pihak Yang Menerima,<br>
         <?php
           
				    echo '<p>'.$this->simrs->dsp_ttd_pj_pasien($idxpasien).'</p>';			 
            echo '('.ucwords(strtolower(@$PIHAK_YANG_MENERIMA)).') <br>';
            echo '<br> Hubungan dengan jenazah : '.$rdata2['HUBUNGAN_DENGAN_JENAZAH'];

          
			?>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Dokter yang menerangkan,<br>
         <?php
            if ($KDDOKTER!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($KDDOKTER).'</p>';			 
             echo '('.$this->simrs->get_nama_karyawan($KDDOKTER).')';
            endif; 
			?>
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