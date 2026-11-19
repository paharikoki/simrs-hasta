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
    $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
         $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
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
        
    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_transfer_internal set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where ID='".trim($this->request->getGet('idt'))."'"); 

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
//echo strlen($this->request->getGet('idx'));
 $sql2 = "SELECT *
		  FROM t_transfer_internal
		  WHERE IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and ID='".trim($this->request->getGet('idt'))."' and STATUSID='1'";

$qry2 =$this->db->query($sql2);
$total_row = $qry2->getNumRows();
foreach ($qry2->getResultArray() as $rdata2);
						
						
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$TGL_TRANSFER = !empty($rdata2['TGL_TRANSFER']) ? $rdata2['TGL_TRANSFER'] : datenow();
$TGL_TERIMA = !empty($rdata2['TGL_TERIMA']) ? $rdata2['TGL_TERIMA'] : datenow();
$ALASAN_TRANSFER= !empty($rdata2['ALASAN_TRANSFER']) ? $rdata2['ALASAN_TRANSFER'] : '';

$CREATED_BY	= !empty($rdata2['CREATED_BY']) ? $rdata2['CREATED_BY'] : '';
				
$IDRUANG_ASAL= !empty($rdata2['IDRUANG_ASAL']) ? $rdata2['IDRUANG_ASAL'] : $idkamar;
if ($IDRUANG_ASAL!='') {
	$qkamar = $this->mapp->qkamarkelas($IDRUANG_ASAL);
	$rkamar = $qkamar->getResultArray();
	$namakamar = $rkamar[0]['NAMA'];
}	else {					
	$namakamar = $rpx[0]['NAMA'];		
}
$NOTT_ASAL= !empty($rdata2['NOTT_ASAL']) ? $rdata2['NOTT_ASAL'] : '';
$KELAS_RAWAT_ASAL= !empty($rdata2['KELAS_RAWAT_ASAL']) ? $rdata2['KELAS_RAWAT_ASAL'] : $kelas;
						
$IDRUANG_TUJUAN= !empty($rdata2['IDRUANG_TUJUAN']) ? $rdata2['IDRUANG_TUJUAN'] : '';
if ($IDRUANG_TUJUAN!='') {
	$qkamar = $this->mapp->qkamarkelas($IDRUANG_TUJUAN);
	$rkamar = $qkamar->getResultArray();
	$namakamar_tujuan = $rkamar[0]['NAMA'];
}	else {					
	$namakamar_tujuan ='';
}
$NOTT_TUJUAN= !empty($rdata2['NOTT_TUJUAN']) ? $rdata2['NOTT_TUJUAN'] : '';
$KELAS_RAWAT_TUJUAN= !empty($rdata2['KELAS_RAWAT_TUJUAN']) ? $rdata2['KELAS_RAWAT_TUJUAN'] : '';
	
$RIWAYAT_PENYAKIT = !empty($rdata2['RIWAYAT_PENYAKIT']) ? $rdata2['RIWAYAT_PENYAKIT'] : '';
$KELUHAN_UTAMA = !empty($rdata2['KELUHAN_UTAMA']) ? $rdata2['KELUHAN_UTAMA'] : '';
$RIWAYAT_ALERGI= !empty($rdata2['RIWAYAT_ALERGI']) ? $rdata2['RIWAYAT_ALERGI'] : '';
						
$GCS = !empty($rdata2['GCS']) ? $rdata2['GCS'] : '';
$TENSI= !empty($rdata2['TENSI']) ? $rdata2['TENSI'] : '';
$TENSI_DIASTOLE= !empty($rdata2['TENSI_DIASTOLE']) ? $rdata2['TENSI_DIASTOLE'] : '';								
$NADI= !empty($rdata2['NADI']) ? $rdata2['NADI'] : '';
$NADI_NOTE= !empty($rdata2['NADI_NOTE']) ? $rdata2['NADI_NOTE'] :'';
									 
$SUHU= !empty($rdata2['SUHU']) ? $rdata2['SUHU'] : '';
$PERNAFASAN= !empty($rdata2['PERNAFASAN']) ? $rdata2['PERNAFASAN'] : '';
$SPO2= !empty($rdata2['SPO2']) ? $rdata2['SPO2'] :'';												 
$NYERI= !empty($rdata2['NYERI']) ? $rdata2['NYERI'] : '';

$ICD_10DOK= !empty($rdata2['ICD_10DOK']) ? $rdata2['ICD_10DOK'] : '';					
$KDDOKTER_PJ	= !empty($rdata2['KDDOKTER_PJ']) ? $rdata2['KDDOKTER_PJ'] : '';	
$PETUGAS_PEMINDAH = !empty($rdata2['PETUGAS_PEMINDAH']) ? $rdata2['PETUGAS_PEMINDAH'] : '';			
						
				
$PEMERIKSAAN_PENUNJANG= !empty($rdata2['PEMERIKSAAN_PENUNJANG']) ? $rdata2['PEMERIKSAAN_PENUNJANG'] : '';		
$BAK = !empty($rdata2['BAK']) ? $rdata2['BAK'] : '';		
$BAB= !empty($rdata2['BAB']) ? $rdata2['BAB'] : '';		
$MOBILISASI= !empty($rdata2['MOBILISASI']) ? $rdata2['MOBILISASI'] : '';			
$MAKAN = !empty($rdata2['MAKAN']) ? $rdata2['MAKAN'] : '';								
						
$_arrvar_perawat = array('ALASAN_MASUK',
'TERAPI_OBAT',
'INJEKSI',
'KATEGORI_TRANSFER',
'TGL_TERIMA',
'KDDOKTER_PENGIRIM',
'PETUGAS_PENDAMPING',
'JENIS_LAYANAN',
'PETUGAS_PENERIMA',
'KDDOKTER_RAWAT_BERSAMA_1',
'KDDOKTER_RAWAT_BERSAMA_2',
'PUPIL',
'REFLEK_CAHAYA',
'DIET',
'PENGGUNAAN_ALAT',
'PROSEDUR_MEDIS',
'RENCANA_OPERASI',
'TEMUAN_SIGNIFIKAN',
'HASIL_PENUNJANG_MEDIS',
'NADI_AFTER',
'NADI_NOTE_AFTER',
'TENSI_DIASTOLE_AFTER',														 
'SUHU_AFTER',
'TENSI_AFTER',
'SPO2_AFTER',
'PERNAFASAN_AFTER',
'GCS_AFTER',
'NYERI_AFTER',
'PUPIL_AFTER',
'REFLEK_CAHAYA_AFTER',
'TENSI_DIASTOLE',
'TENSI_DIASTOLE_AFTER',
'INFUS','MAKAN','DRAIN','IVFD','O2','PERAWATAN_LAIN'												
);
  foreach ( $_arrvar_perawat as $val) :  
		 ${$val} = (!empty($rdata2[''.$val.'']) OR @$rdata2[''.$val.'']!='')?@$rdata2[''.$val.'']:'';
  endforeach;
        
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         RM-76 &nbsp; &nbsp; 
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>TRANSFER PASIEN ANTAR UNIT<u></strong></span> 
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
				
<table width="100%" border="0">
  <tbody>
    <tr>
      <td width="10%">Kamar / NoTT</td>
      <td width="40%">:  <?=$namakamar?> / <?=$NOTT_ASAL?> </td>
			<td width="10%">Tgl MRS</td>
      <td>: <?=dateformatindo($tgl_masukrs,92)?></td>
    </tr>
  </tbody>
</table>
<br>
<table width="100%" border="1" cellpadding="2" cellspacing="0">
  <tbody>
    <tr>
      <td width="15%">Tanggal Transfer</td>
      <td width="85%"><?=dateformatindo($TGL_TRANSFER)?></td>
    </tr>
	</tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0">
  <tbody>
    <tr>
			<td width="15%">Dari Ruang / Kamar</td>
      <td width="35%"><?php 
				echo $namakamar.' / '.$NOTT_ASAL;
			
			
				?></td>
      <td width="15%">Ruang / Kamar Tujuan</td>
      <td width="35%"><?php 
					echo $namakamar_tujuan.' / '.$NOTT_TUJUAN;
				
				?></td>
    </tr>
    <tr>
			<td>Kelas Asal</td>
      <td> <?php echo $this->mapp->get_kelas($KELAS_RAWAT_ASAL); ?></td>
      <td>Kelas Tujuan</td>
      <td ><?php echo $this->mapp->get_kelas($KELAS_RAWAT_TUJUAN); ?></td>
    </tr>
  </tbody>
</table>
   
	<table width="100%" border="1" cellpadding="2" cellspacing="0">
    <tr>
      <td width="15%">Dokter PJ</td>
      <td><?=$this->simrs->get_nama_karyawan($KDDOKTER_PJ)?></td>
    </tr>
		<tr>
      <td>Dokter Rawat Bersama</td>
      <td><?php if($KDDOKTER_RAWAT_BERSAMA_1!==''): echo $this->simrs->get_nama_karyawan($KDDOKTER_RAWAT_BERSAMA_1); endif; ?> <br> 
				<?php if($KDDOKTER_RAWAT_BERSAMA_2!==''): echo $this->simrs->get_nama_karyawan($KDDOKTER_RAWAT_BERSAMA_2); endif; ?> </td>
    </tr>
		<tr>
      <td>Keluhan Utama</td>
      <td><?php
        echo $KELUHAN_UTAMA;
        ?></td>
    </tr>
    <tr>
      <td>Riwayat Penyakit</td>
      <td><?php
        echo $RIWAYAT_PENYAKIT;
        ?></td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td><?php
   		echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$RIWAYAT_ALERGI);
    ?></td>
    </tr>
		 <tr>
      <td>Diagnosa</td>
      <td><?=$ICD_10DOK?></td>
    </tr>
    <tr>
      <td>Alasan Admisi</td>
      <td><?=$ALASAN_MASUK?></td>
    </tr>
    
    <tr>
      <td>Kondisi saat akan ditransfer</td>
      <td><table width="100%" border="1" cellpadding="2" cellspacing="0">
    <tr valign="top">
      <td width="10%">Pernafasan</td>
      <td width="25%"><?=$PERNAFASAN?></td>
      <td width="10%">Tensi</td>
      <td width="25%"><?php
			    echo 'Sistole : '.$TENSI.' mmHg <br>';
					echo 'Diastole : '.$TENSI_DIASTOLE.' mmHg <br>';	
          ?></td>
      <td width="10%">Nadi</td>
      <td width="20%"><?php
          echo  $NADI.' x/menit ';
				 	echo ' ('; 
					echo $NADI_NOTE=='1'?'Reguler':'Ireguler'; 
					echo ')';
    
          ?></td>
    </tr>
    <tr valign="top">
      <td>SPO2</td>
      <td><?=$SPO2?></td>
      <td>Suhu</td>
      <td><?=$SUHU?></td>
      <td>GCS</td>
      <td><?=$GCS?></td>
    </tr>
    <tr>
      <td>Pupil</td>
      <td><?=$PUPIL?></td>
      <td>Reflek Cahaya</td>
      <td><?=$REFLEK_CAHAYA?></td>
      <td>Skala Nyeri</td>
      <td><?=$NYERI?></td>
    </tr>
</table></td>
    </tr>
		<tr>
      <td>Diet</td>
      <td><?=$DIET?> 
			<span class="pl-5">&nbsp; &nbsp; &nbsp;  Makan :  
			   <?php $array_item = ['Oral'=>'1','Sonde'=>'2']; 
				echo extract_radio_single_1($MAKAN, $array_item); ?>
				</span>
			</td>
    </tr>
		<tr>
      <td>BAK</td>
      <td><?php  $array_item =['Tidak'=>'0','Spontan'=>'1','Inkontinen'=>'2','Dower Kateter'=>'3','Kondom Kateter'=>'4'];
	echo extract_radio_single_1($BAK, $array_item); ?></td>
    </tr>
		<tr>
      <td>BAB</td>
      <td><?php $array_item =['Tidak'=>'0','Rutin'=>'1','Inkontinen'=>'2','Anuspreter'=>'3'];
	echo extract_radio_single_1($BAB, $array_item); ?></td>
    </tr>
		<tr>
      <td>Mobilisasi</td>
      <td><?php $array_item =['Jalan'=>'1','Duduk'=>'2','Tirah Baring'=>'3'];
	echo extract_radio_single_1($MOBILISASI, $array_item); ?></td>
    </tr>
		<tr>
      <td>Saat ini menggunakan</td>
      <td><?php 
				if ($DRAIN!=''):
				echo 'Drain, Jenis / Di bagian / Tekanan :'.$DRAIN.'<br>'; endif;
				if ($IVFD!=''):
				echo 'IVFD, P / D / VIP Score / Lokasi : '.$IVFD.'<br>'; endif;
				if ($O2!=''):
				echo 'O2, Metode Pemberian : '.$O2.'<br>'; endif;
				if ($PENGGUNAAN_ALAT!=''):
				$array_item = ['Pipa Lambung'=>'1'];
				echo extract_checkbox_val($PENGGUNAAN_ALAT,$array_item); endif; ?></td>
    </tr>
		<tr>
      <td colspan="2">Terapi</td>
     
    </tr>
		<tr>
      <td>Infus (dalam 24 jam)</td>
      <td><?=$INFUS?></td>
    </tr>
		<tr>
      <td>Obat Injeksi</td>
      <td><?php
        echo $INJEKSI;
        ?></td>
    </tr>
	<tr>
      <td>Obat Oral</td>
      <td><?php
        echo $TERAPI_OBAT;
        ?></td>
    </tr>
		
 
</table>
			<table width="100%" border="1" cellpadding="2" cellspacing="0">
  <tbody>
    <tr>
      <td width="25%">Prosedur Medis yang telah dilakukan (jelaskan : jenis, tanggal pelaksaan, hasil, komplikasi, dll) </td>
      <td width="75%"><?php
        echo $PROSEDUR_MEDIS;
        ?></td>
    </tr>
    <tr valign="top">
      <td>Pemeriksaan Penunjang </td>
      <td><?php
        echo $PEMERIKSAAN_PENUNJANG;
        ?></td>
    </tr>
    <tr>
      <td>Rencana Operasi / Tindakan Medis / Pemeriksaan Penunjang Medis (kapan, dimana, persiapan yang telah dilakukan) </td>
      <td><?php
        echo $RENCANA_OPERASI;
        ?></td>
    </tr>
    <tr>
      <td>Perawatan lain yang diterima oleh pasien</td>
      <td><?php
        echo $PERAWATAN_LAIN;
        ?></td>
    </tr>
    <tr>
      <td>Temuan signifikan dan hal-hal yang berhubungan dengan kondisi pasien (Dekubitus, Rendam, dll) </td>
      <td><?php
        echo $TEMUAN_SIGNIFIKAN;
        ?></td>
    </tr>
    <tr>
      <td>Hasil Penunjang Medis yang disertakan</td>
      <td><?php
        echo $HASIL_PENUNJANG_MEDIS;
        ?></td>
    </tr>
    <tr>
      <td>Alasan transfer</td>
      <td><?php $array_item = ['Indikasi Medis'=>'1','Permintaan Pasien/keluarga'=>'2','Penyesuaian Kelas'=>'3'];
	  	echo extract_checkbox_val($ALASAN_TRANSFER,$array_item); ?></td>
    </tr>
    <tr>
      <td>Kategori Pasien Transfer</td>
      <td>Derajat Pasien
      <br>        <?php $array_item =['Derajat 0'=>'0','Derajat 1'=>'1','Derajat 2'=>'2','Derajat 3'=>'3'];
				echo extract_radio_single_1($KATEGORI_TRANSFER, $array_item);
	 ?></td>
    </tr>
  </tbody>
</table>
			<table width="100%" border="1" cellpadding="2" cellspacing="0">
  <tbody>
    <tr>
      <td width="20%">Nama Petugas Pendamping</td>
      <td><?php echo $this->simrs->get_nama_karyawan($PETUGAS_PENDAMPING); ?></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0">
  <tbody>
    <tr>
      <td width="15%">Kondisi Setelah Transfer</td>
      <td>Tanggal & Jam Terima :  
      <?php if ($TGL_TERIMA!=''): echo dateformatindo($TGL_TERIMA); endif; ?></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><table width="100%" border="1" cellpadding="2" cellspacing="0">
    <tr valign="top">
      <td width="10%">Pernafasan</td>
      <td width="25%"><?=$PERNAFASAN_AFTER?></td>
      <td width="10%">Tensi</td>
      <td width="25%"><?php
			
          echo 'Sistole : '.$TENSI_AFTER.' mmHg <br>';
					echo 'Diastole : '.$TENSI_DIASTOLE_AFTER.' mmHg <br>';	
          ?></td>
      <td width="10%">Nadi</td>
      <td width="20%"><?php
          echo $NADI_AFTER.' x/menit ';
					echo ' ('; 
					echo $NADI_NOTE_AFTER=='1'?'Reguler':'Ireguler'; 
					echo ')';
    
          ?></td>
    </tr>
    <tr>
      <td>SPO2</td>
      <td><?=$SPO2_AFTER?></td>
      <td>Suhu</td>
      <td><?=$SUHU_AFTER?></td>
      <td>GCS</td>
      <td><?=$GCS_AFTER?></td>
    </tr>
    <tr>
      <td>Pupil</td>
      <td><?=$PUPIL_AFTER?></td>
      <td>Reflek Cahaya</td>
      <td><?=$REFLEK_CAHAYA_AFTER?></td>
      <td>Skala Nyeri</td>
      <td><?=$NYERI_AFTER?></td>
    </tr>
</table></td>
    </tr>
  </tbody>
</table>
			<table width="100%" border="1" cellpadding="2" cellspacing="0">
  <tbody>
    <tr>
      <td width="20%">Perawat yang memindahkan</td>
      <td width="80%"><?php if($PETUGAS_PEMINDAH!==''): echo $this->simrs->get_nama_karyawan($PETUGAS_PEMINDAH,'1','selperawat_pemindah'); endif; ?></td>
    </tr>
    <tr>
      <td>Perawat yang menerima</td>
      <td><?php if($PETUGAS_PENERIMA!==''): $this->simrs->get_nama_karyawan($PETUGAS_PENERIMA,'1','selperawat_penerima'); endif; ?></td>
    </tr>
  </tbody>
</table>
<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr valign="top">
        <td align="center" width="10%">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td><br>Perawat yang memindahkan,
        <?php
            if ($PETUGAS_PEMINDAH!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($PETUGAS_PEMINDAH).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($PETUGAS_PEMINDAH).')';
            endif; 
			?>
        </td>
        <td>
      
         </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Perawat yang menerima,<br>
         <?php
            if ($PETUGAS_PENERIMA!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($PETUGAS_PENERIMA).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($PETUGAS_PENERIMA).')';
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