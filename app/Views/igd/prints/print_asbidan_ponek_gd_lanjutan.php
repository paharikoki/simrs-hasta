<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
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
	<script src="<?=PLUGIN_URL?>jquery/jquery.min.js"></script>
	<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>imgnotes.min.css">
<?php 
$koderm = 'RM-00d';
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('igd'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
    return redirect()->to(base_url('igd'));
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
      $namaklinik =  $nama_kamar = $rpx[0]['namaklinik'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      $tgl_mrs = $rpx[0]['JAMREG'];
    } else {
        return redirect()->to(base_url('igd'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
  $this->mrajal->update_printcounter_asesmen('t_diagnosakep',$idxdaftar,$koderm);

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
$sql1 = $this->db->query("SELECT a.*,b.* FROM t_diagnosakep a 
left join t_detail_diagnosakep b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
	WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and STATUSID='1' and KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");		
     foreach ($sql1->getResultArray() as $rdata);
     $total_rows = $sql1->getNumRows();
     $id_diagnosakep	= !empty($rdata['id_diagnosakep']) ? $rdata['id_diagnosakep'] : '';
$_arrvar_perawat = ['id_kategori','id_diagnosis','id_penyebab','id_gejala','id_kriteria_luaran','id_kriteria_hasil','id_int_observasi','id_int_terapeutik','id_int_edukasi','id_int_kolaborasi','id_imp_observasi','id_imp_terapeutik','id_imp_edukasi','id_imp_kolaborasi']; 	

	 foreach ( $_arrvar_perawat as $val) :  
	 	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
   endforeach;
						
     $KASUS_BL_PERAWAT = !empty($rdata['KASUS_BL'])?$rdata['KASUS_BL']:'';
		 $JENIS_PELAYANAN	= !empty($rdata['JENIS_PELAYANAN']) ? $rdata['JENIS_PELAYANAN'] : '';	
     $ANAMNESIS	= !empty($rdata['ANAMNESIS']) ? $rdata['ANAMNESIS'] : '';
     $AUTO_ANAMNESIS	= !empty($rdata['AUTO_ANAMNESIS']) ? $rdata['AUTO_ANAMNESIS'] : '';
     $HETERO_ANAMNESIS	= !empty($rdata['HETERO_ANAMNESIS']) ? $rdata['HETERO_ANAMNESIS'] : '';
     $HETERO_ANAMNESIS_DARI	= !empty($rdata['HETERO_ANAMNESIS_DARI']) ? $rdata['HETERO_ANAMNESIS_DARI'] : '';
     $HETERO_ANAMNESIS_HUBUNGAN	= !empty($rdata['HETERO_ANAMNESIS_HUBUNGAN']) ? $rdata['HETERO_ANAMNESIS_HUBUNGAN'] : '';
     $CARA_MASUK	= !empty($rdata['CARA_MASUK']) ? $rdata['CARA_MASUK'] : '';
		 $KDPOLY= !empty($rdata['KDPOLY']) ? $rdata['KDPOLY'] : '';
		 $created_by1 = !empty($rdata['created_by']) ? $rdata['created_by'] : '';	
		 $ID_DETAIL= !empty($rdata['ID_DETAIL']) ? $rdata['ID_DETAIL'] : '';	
						

		$_arrvar_perawat = ['RIWAYAT_PENYAKIT',
		'RIWAYAT_PENGOBATAN',
		'RIWAYAT_ALERGI',
		'RIWAYAT_KELAHIRAN',
		'BB_LAHIR',	
		'EVALUASI_S',
		'EVALUASI_O',
		'EVALUASI_A',
		'EVALUASI_P'];
		 foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
		 endforeach;

$_arrvar_perawat = ['GCS',
'TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE',		
'NADI_NOTE',										
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'SUHU',
'PERNAFASAN',
'NYERI',
'SKALA_NYERI',
'SKOR_NYERI',
'PEMICU_NYERI',
'MENJALAR_NYERI',
'KUALITAS_NYERI',
'FAKTOR_NYERI',
'FREKUENSI_NYERI',
'LAMA_NYERI',
'LOKASI_NYERI','GDS','SKOR_CPOT'];
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
												

$_arrvar_perawat =['RESIKO_JATUH',
'RESIKO_JATUH_1',
'RESIKO_JATUH_2',
'RESIKO_JATUH_SKOR',	
'RESIKO_MALNUTRISI_1',
'RESIKO_MALNUTRISI_2',
'RESIKO_MALNUTRISI_3',
'RESIKO_MALNUTRISI_4',
'RESIKO_MALNUTRISI_PENYAKIT',
'RESIKO_MALNUTRISI_SKOR'];
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
												
	
$_arrvar_perawat =['MASALAH_SOSIAL',
'MASALAH_SPIRITUAL',
'MASALAH_BAHASA',
'MASALAH_EKONOMI',
'MASALAH_PSIKOLOGI',
'MASALAH_KEYAKINAN',
'STATUS_HAMIL',
'HAMIL_G',
'HAMIL_P',
'HAMIL_AB',
'USIA_KEHAMILAN',
'HPHT',
'JALAN_NAFAS',
'POLA_NAFAS',
'SIRKULASI',
'AKRAL',
'JALAN_NAFAS_AFTER',
'POLA_NAFAS_AFTER',
'SIRKULASI_AFTER',
'AKRAL_AFTER',									 
'ALAT_PERIKSA',									 
'LAIN_LAIN',
'PEMERIKSAAN_PENUNJANG',
'EDUKASI_PASIEN',
'BERKAS_DIBAWA',
'BERKAS_KETERANGAN',
'KETERGANTUNGAN','SPESIALIS_IGD',
'RESIKO_DEKUBITUS_1','RESIKO_DEKUBITUS_2','RESIKO_DEKUBITUS_3','RESIKO_DEKUBITUS_4',
'RESIKO_DEKUBITUS_5','LOKASI_DEKUBITUS',
'PEMASANG_GELANG_IDENTITAS',		
'WARNA_GELANG_IDENTITAS',		
'PEMASANG_GELANG_PENANDA',		
'WARNA_GELANG_PENANDA',
'TGL_EVALUASI',
'KONDISI_PASIEN',
'GCS_AFTER',
'TEKANAN_DARAH_AFTER',
'TEKANAN_DARAH_DIASTOLE_AFTER',
'SUHU_AFTER',
'NADI_AFTER',
'SPO2_AFTER',
'RR_AFTER',
'NATIONAL_EWS_SCORE',
'PEDRIATIC_EWS_SCORE',
'DOWN_SCORE','EVALUASI_A_AFTER','EVALUASI_P_AFTER','TRANSPORTASI_PULANG','DIAGNOSIS_KEB'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
$NADI_NOTE_AFTER = 	!empty($rdata['NADI_NOTE_AFTER']) ? $rdata['NADI_NOTE_AFTER'] : '0';	

$_arrvar_perawat_anak =['FLACC_WAJAH','FLACC_KAKI','FLACC_AKTIFITAS','FLACC_MENANGIS','FLACC_BERSUARA','FLACC_SKOR'];
foreach ( $_arrvar_perawat_anak as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
						
$_arrvar_perawat = ['LEOPOLD_I',
'LEOPOLD_II',
'LEOPOLD_III',
'LEOPOLD_IV',
'HIS',
'TBJ',
'DJJ',
'VV',
'VT'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;			
		
	    $tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
      $jam_mulai =  !empty($rdata['jam_mulai']) ? date('H:i:s',strtotime($rdata['jam_mulai'])) : '';
	     $jam_selesai =  !empty($rdata['jam_selesai']) ? date('H:i:s',strtotime($rdata['jam_selesai'])) : '';

        
           include APPPATH.'Views/inc.header_label.php'; ?>

 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>ASESMEN KEBIDANAN GD PONEK<u></strong></span> 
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
					<td width="10%">Klinik / Ruang</td>
					<td width="25%">: <?=$nama_kamar?></td>
					<td width="10%">Tgl MRS</td>
					<td width="20%">: <?=dateformatindo($tgl_mrs,92)?></td>
					<td width="10%">Cara Bayar</td>
					<td width="25%">: <?=$carabayar?></td>
				</tr>
			</tbody>
</table>
<table  width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#dadada"><strong>I. ASESMEN AWAL KEPERAWATAN (DIISI OLEH PERAWAT )</strong> Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                  <?php
								 $qd = $this->mrajal->perawat_x_diagnosis($idxdaftar);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['created_by1'])=='0' && session()->get('idprofesi')=='6') {
									    echo session()->get('nama');;
									 } else if (trim($rd['created_by1'])!='0') {
										
                                        echo $this->simrs->get_nama_karyawan($rd['created_by']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='6') { 
								    echo session()->get('nama');;
									  } else {
									   echo 'Belum Ada Perawat Yang Menangani';
									  }
								  }
								 ?>
                           
            
			</td>
		</tr>	 
</table>	 
<table width="100%"  border="1" cellpadding="2" cellspacing="0">

    <tr>
        <td colspan="2" class="font12 bold"><strong>Anamnesis</strong></td>
    </tr>
	
	<tr>
        <td width="20%">Jenis Pelayanan</td>
		<td><?php 
    $array_item =['Bedah'=>'1','Non Bedah'=>'2','Kebidanan'=>'3','Anak'=>'4','Psikiatrik'=>'5'];
    echo extract_checkbox_val($SPESIALIS_IGD,$array_item);
	?></td>
    </tr>
    <tr>
			<td>Informasi di dapat dari</td>
			<td><input type="checkbox" class="simple" value="1" name="selauto_anamnesis" <? if($AUTO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Auto Anamnesis <br><input type="checkbox" class="simple" value="1" name="selhetero_anamnesis" <? if($HETERO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Hetero Anamnesis dari : <?=$HETERO_ANAMNESIS_DARI?> <br>
				
				  Hubungan :  <?=$HETERO_ANAMNESIS_HUBUNGAN?>
				
		  </td>
		</tr>
		<tr>
		  <td>Cara Masuk</td>
		  <td><?php
		  echo $CARA_MASUK;
	
		  ?></td>
	  </tr>
    <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo $ANAMNESIS;
        ?>
       </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
        <td><?php
        echo $RIWAYAT_PENYAKIT;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
        <td><?php
        echo $RIWAYAT_PENGOBATAN;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Kelahiran</td>
        <td><?php
        
				 echo 	$RIWAYAT_KELAHIRAN;
					if ($BB_LAHIR!=''):
				 echo '<br> Berat Badan Lahir : '.$BB_LAHIR. ' gram';
					endif;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Alergi</td>
        <td><?php 
       
        echo str_replace(['0','1|'],['Tidak','Ya : '],$RIWAYAT_ALERGI); ?></td>
    </tr>
</table>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
    <tr>
        <td width="20%">Masalah Psikologis</td>
        <td width="30%"><?php 
        echo str_replace(['0','1|'],['Tidak','Ya : '],$MASALAH_PSIKOLOGI); ?></td>
			  <td width="20%">Masalah Ekonomi</td>
        <td width="30%"><?php 
         echo str_replace(['0','1|'],['Tidak','Ya : '],$MASALAH_EKONOMI); ?></td>
    </tr>
    <tr>
        <td width="20%">Masalah Sosial</td>
        <td><?php 
         echo str_replace(['0','1|'],['Tidak','Ya : '],$MASALAH_SOSIAL); ?></td>
			 <td width="20%">Masalah Bahasa</td>
        <td><?php 
         echo str_replace(['0','1|'],['Tidak','Ya : '],$MASALAH_BAHASA); ?></td>
    </tr>
    <tr>
        <td width="20%">Masalah Spiritual</td>
        <td><?php 
         echo str_replace(['0','1|'],['Tidak','Ya : '],$MASALAH_SPIRITUAL); ?></td>
			 <td width="20%">Hal Yang Bertentangan dengan Keyakinan</td>
        <td><?php 
        echo str_replace(['0','1|'],['Tidak','Ya : '],$MASALAH_KEYAKINAN); ?></td>
    </tr>
    
	
	</table>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
    <tr>
    <td valign="top" width="20%">Status Kehamilan : </td>
    <td valign="top"><?php
	  $_arryes = array('0'=>'Tidak Hamil','1'=>'Hamil');
    if ($STATUS_HAMIL!=''):
      echo $_arryes[@$STATUS_HAMIL];
      endif;
	  
	  ?>
    <div id="hamil_ya">
        G. <?php
        echo $HAMIL_G;
        ?> &nbsp;   &nbsp;
        P. <?php
        echo $HAMIL_P;
        ?>  &nbsp;  &nbsp;
        Ab. <?php
        echo $HAMIL_AB;
        ?>  &nbsp;  &nbsp; <br><br>
			HPHT : <?php
        echo $HPHT;
        ?>  &nbsp;  &nbsp; 
Usia Kehamilan : <?php
        echo $USIA_KEHAMILAN;
        ?> 
mgg  &nbsp; 
 
    </div></td>
  </tr>
    </table>
	<?php include (APPPATH."Views/rajal/prints/inc.print_ttv.php"); ?>			
<table border="1" cellpadding="2" cellspacing="0" width="100%">
	  <tr>
        <td width="20%">GDS</td>
        <td><?php
       
        echo $GDS;
        ?> mg/dl</td>
    </tr>
    <tr>
        <td width="20%">Jalan  Nafas</td>
        <td><?php
       
        echo $JALAN_NAFAS;
        ?></td>
    </tr>
      <tr>
        <td width="20%">Pernafasan</td>
        <td><?php
       
        echo $POLA_NAFAS;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Sirkulasi</td>
        <td><?php
        
        echo $SIRKULASI;
        ?></td>
    </tr>
	<tr>
        <td width="20%">Akral</td>
        <td><?php
        
        echo $AKRAL;
        ?></td>
    </tr>
    </table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
        <td colspan="2"><strong>Asesmen Nyeri</strong></td>
    </tr>
    <tr>
    <td valign="top" width="20%"><p>Apakah Ada Keluhan Nyeri ?</p>
        <?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
     if ($NYERI=='1') echo 'Ya'; else echo 'Tidak';
    ?></td>
    <td valign="top">
        <?php
        if ($umur_th < 14) {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/wong-baker-faces-scale.png" class="img-fluid text-center">';
        } else {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/Skala-Nyeri-FIX.jpg" class="img-fluid text-center">';
        }
        ?>
        <div id="adanyeri">
					 <?php
        if ($umur_th < 3) { ?>
					<p class="text-bold pt-2">Untuk usia < 3 tahun dengan FLACC</p>
					<table width="100%" border="1" cellpadding="2" cellspacing="0">
  <tbody>
    <tr valign="top">
      <td width="5%"><strong>No</strong></td>
      <td width="15%"><strong>Indikator</strong></td>
      <td width="70%"><strong>Deskripsi</strong></td>
      <td width="10%"><strong>Skor</strong></td>
    </tr>
    <tr>
      <td>1</td>
      <td>Face (Wajah)</td>
      <td><?php $array_item=['Tidak ada ekspresi tertentu / tersenyum'=>'0','Sesekali meringis,mengerutkan dahi,tidak tertarik'=>'1','Sering mengerutkan dahi, rahang, terkatup, dagu gemetar'=>'2']; 
       						echo extract_radio_single($FLACC_WAJAH, $array_item);
					?></td>
      <td><span id="skor_flacc_1"><?=$FLACC_WAJAH?></span></td>
    </tr>
    <tr>
      <td>2</td>
      <td>Legs (Kaki)</td>
      <td><?php $array_item=['Normal / Santai'=>'0','Cemas, gelisah, tegang'=>'1','Menendang, menarik kaki'=>'2']; 
       					echo extract_radio_single($FLACC_KAKI, $array_item);
					?></td>
      <td><span id="skor_flacc_2"><?=$FLACC_KAKI?></td>
    </tr>
    <tr>
      <td>3</td>
      <td>Activity (Aktifitas)</td>
      <td><?php $array_item=['Berbaring tenang, posisi normal, bergerak mudah'=>'0','Menggeliat, tegang'=>'1','Melengkung, kaku, menyentak'=>'2']; 
       						echo extract_radio_single($FLACC_AKTIFITAS, $array_item);
					?></td>
      <td><span id="skor_flacc_3"><?=$FLACC_AKTIFITAS?></td>
    </tr>
    <tr>
      <td>4</td>
      <td>Cry (tangis)</td>
      <td><?php $array_item=['Tidak ada teriakan, tenang'=>'0','Mengerang, merintih, mengeluh'=>'1','Menangis terus, terisak, mengeluh terus-terusan'=>'2']; 
       						echo extract_radio_single($FLACC_MENANGIS, $array_item);
					?></td>
      <td><span id="skor_flacc_4"><?=$FLACC_MENANGIS?></td>
    </tr>
    <tr>
      <td>5</td>
      <td>Consolabilty</td>
      <td><?php $array_item=['Puas, tenang, santai'=>'0','Sesekali dihibur, dialihkan, diyakinkan dengan sentuhan'=>'1','Sulit untuk dihibur dan dibuat nyaman'=>'2']; 
       						echo extract_radio_single($FLACC_BERSUARA, $array_item);
					?></td>
      <td><span id="skor_flacc_5"><?=$FLACC_BERSUARA?></td>
    </tr>
    <tr>
      <td colspan="3">Total</td>
			<td><span id="total_skor_flacc"><?=$FLACC_SKOR?> </span>
				</td>
    </tr>
		 <tr>
      <td colspan="3">Kesimpulan : <strong class="text-sm text-red"><div id="flacc_kesimpulan">
				<?php 
		if ($FLACC_SKOR==0) {
		 	echo 'Tidak Nyeri';	
	  } else  if ($FLACC_SKOR>=1 && $FLACC_SKOR<=3) {
	   	echo 'Byeri Ringan';	
	  } else if ($FLACC_SKOR>=4 && $FLACC_SKOR<=6) {
			echo 'Nyeri Sedang';	
		} else if ($FLACC_SKOR>=7 && $FLACC_SKOR<=9) {
			echo 'Nyeri Berat';	
		} else if ($FLACC_SKOR>=10) {
			echo 'Nyeri Sangat Berat';	
		} ?> </div></strong></td>
      <td></td>
    </tr>
  </tbody>
</table><br>
					<?php } else { ?>
        <table border="1" cellpadding="2" cellspacing="0" class="font11" id="tblnyeri" width="100%">
					<tr>
                <td width="15%">Skor Nyeri</td>
                <td width="35%"><?php
  
      echo $SKOR_NYERI;
    
   
    ?></td>
                <td width="15%">Skala Nyeri</td>
                <td width="35%"><?php  
								$_arr_p1 =array('Ringan','Sedang','Berat');
   							echo $SKALA_NYERI;
     ?></td>
            </tr>
            <tr>
                <td width="15%">Frekuensi Nyeri</td>
                <td width="35%"><?php
     $array_item=['Jarang'=>'1','Hilang timbul'=>'2','Terus Menerus'=>'3']; 
   $key = array_search($FREKUENSI_NYERI, $array_item); echo $key;
    ?></td>
                <td width="15%">Lama Nyeri</td>
                <td width="35%"><?php echo $LAMA_NYERI; ?></td>
            </tr>
            <tr>
                <td width="15%">Menjalar</td>
                <td width="35%"><?php $array_item=['0'=>'Tidak','1'=>'Ya, ke']; 
									 echo str_replace(['0','1|'],['Tidak','Ya, ke : '],$MENJALAR_NYERI);
         				?></td>
                <td width="15%">Kualitas Nyeri</td>
                <td width="35%"><?php
     $array_item=['Tumpul'=>'1','Tajam'=>'2','Panas/terbakar Faktor'=>'3']; 
			$key = array_search($KUALITAS_NYERI, $array_item); echo $key;
    
    ?></td>
            </tr>
            <tr>
                <td width="15%">Pemicu</td>
                <td width="35%"><?php echo $PEMICU_NYERI; ?></td>
                <td width="15%">Faktor pengurang / penghilang nyeri</td>
                <td width="35%"><?php echo $FAKTOR_NYERI; ?></td>
            </tr>
            <tr>
                <td width="15%">Lokasi Nyeri</td>
                <td width="35%"><?php echo $LOKASI_NYERI; ?></td>
                <td width="15%"></td>
                <td width="35%"></td>
            </tr>
        </table><?php } ?>
       </div>
		</td>
  </tr>
    </table>
	<?php if ($SKOR_CPOT!='') : ?>	
	<table width="100%" border="1" cellpadding="2" cellspacing="0">
    <tr>
        <td colspan="2">Untuk pasien tidak sadar (GCS<15) lakukan skrining dan asesmen menggunakan CPOT (Critical Care Observation Tool)</td>
				
    </tr>
		  <tr>
        <td width="20%">Skor CPOT</td>
				 <td><?php echo $SKOR_CPOT;
     echo ' &nbsp; &nbsp; ( 0 = tidak nyeri; 1-3 = nyeri ringan; 4-6 = nyeri sedang; 7-9 = nyeri berat; 10 = nyeri sangat berat )';
   
    ?></td>
    </tr>
</table>	
<?php endif; ?>		
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
        <td colspan="2"><strong>Asesmen Fungsional, Nutrisi, dan Risiko Jatuh</strong></td>
    </tr>
    <tr>
        <td width="20%"><strong>Asesmen Fungsional</strong></td>
        <td> Ketergantungan  &nbsp;&nbsp;&nbsp; : <?php
        $array_item =['Mandiri','Partial','Total'];
        echo $KETERGANTUNGAN;
        ?></td>
    </tr>
    <tr>
        <td colspan="2"><strong>Skrining Nutrisional dengan MST (Malnutrition Screening Tool)</strong>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
          <tr>
                <td>No</td>
							  <td>Parameter</td>
                <td>Skor</td>
            </tr>
            <tr valign="top">
							  <td>1</td>
                <td>Apakah pasien mengalami penurunan berat badan yang tidak diinginkan dalam 6 bulan terakhir ? <br>
								<?php 	
								  echo str_replace('#',' (',$RESIKO_MALNUTRISI_1).' )';
									?>
							  </td>
                <td><span id="skor_malnutrisi_1"><?=get_skor($RESIKO_MALNUTRISI_1)?></span></td>
            </tr>
						<tr valign="top">
							  <td>2</td>
                <td>Apakah asupan makan berkurang karena penurunan nafsu makan/kesulitan menerima makanan ? 
									<?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
										echo extract_radio_single($RESIKO_MALNUTRISI_2, $array_item);
       					
									?>
							  </td>
							<td><span id="skor_malnutrisi_2"><?=$RESIKO_MALNUTRISI_2?></span></td>
            </tr>
						<tr valign="top">
							  <td>&nbsp;</td>
                <td>Total Skor</td>
                <td><div id="total_skor_gizi"><?=$RESIKO_MALNUTRISI_SKOR?></div><input type="hidden" value="<?=$RESIKO_MALNUTRISI_SKOR?>" name="txtgizi_skor" id="txtgizi_skor"></td>
            </tr>
						<tr valign="top">
							  <td>3</td>
                <td>Pasien dengan diagnosa khusus, <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
								if ($RESIKO_MALNUTRISI_3=='0') {
       						echo  'Tidak (0)';
								} else { 
									echo  'Ya (1), ';
									$array_item = ['DM'=>'1','CKD'=>'2','CVA'=>'3','Jantung'=>'4','Kemoterapi'=>'5','Geriatri'=>'6','Imunitas menurun'=>'7'];
									echo extract_checkbox_val($RESIKO_MALNUTRISI_PENYAKIT,$array_item); 
								}
										?> <br>
								
										<strong class="text-bold">Kesimpulan :
<div id="gizi_kesimpulan">
    <?php
	if ($RESIKO_MALNUTRISI_SKOR<=1 && $RESIKO_MALNUTRISI_SKOR!='') {
	  echo 'Tidak Berisiko Malnutrisi';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=2) {
		 echo 'Berisiko Malnutrisi, rujuk ke ahli gizi mendapatkan terapi gizi lebih lanjut';	
	} else {
		echo '';
	}  

	?>
    </div></strong>
							  </td>
                <td></td>
            </tr>
        </table>

        </td>
    </tr>
    <tr>
        <td colspan="2"><strong>Asesmen Risiko Jatuh (get up and go test)</strong>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
        <tr>
                <td width="80%">Parameter</td>
              <td width="20%"></td>
                
            </tr>
            <tr>
                <td>a. Cara berjalan pasien tidak seimbang/sempoyongan/limbung/menggunakan alat bantu</td>
                <td><?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       						echo extract_radio_single($RESIKO_JATUH_1, $array_item);
									
									?></td>
                
            </tr>
					  <tr>
                <td>b. Menompang saat akan duduk (memegang pinggiran kursi/tempat tidur/ benda lain saat akan duduk )</td>
                <td><?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
									echo extract_radio_single($RESIKO_JATUH_2, $array_item);
        	 ?></td>
                
            </tr>
					<tr>
                <td>Kesimpulan</td>
                <td><strong class="text-sm text-red"><div id="resiko_jatuh_skor">
    <?php
	if ($RESIKO_JATUH_SKOR==1) {
		 echo 'Risiko Rendah';	
	  
	} else  if ($RESIKO_JATUH_SKOR==2) {
	   
		 echo 'Risiko Tinggi';	
	}  else if ($RESIKO_JATUH_SKOR==0 && $RESIKO_JATUH_SKOR!='') {
	  echo 'Tidak Berisiko';	
	}  
	?>
    </div></strong>
    </td>
                
          </tr>
        </table>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
  <tbody>
    <tr>
      <td colspan="4"><strong>Asesmen Risiko Dekubitus</strong></td>
    </tr>
    <tr>
      <td width="20%">Pasien menggunakan Kursi roda / bantuan</td>
      <td width="30%"><?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
		$DEKUBITUS_1	= ($RESIKO_DEKUBITUS_1=='1')?'Ya':'Tidak';	
    echo $DEKUBITUS_1;
    ?></td>
      <td width="20%">Inkontinensia uri / alvi</td>
      <td width="30%"><?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
   $DEKUBITUS_2	= ($RESIKO_DEKUBITUS_2=='1')?'Ya':'Tidak';	
    echo $DEKUBITUS_2;
    ?></td>
    </tr>
    <tr>
      <td>Riwayat Luka dekubitus / saat ini ada dekubitus</td>
      <td><?php
    $DEKUBITUS_3	= ($RESIKO_DEKUBITUS_3=='1')?'Ya':'Tidak';	
    echo $DEKUBITUS_3;
    ?></td>
      <td>Usia >= 60 tahun</td>
      <td><?php
     $DEKUBITUS_4	= ($RESIKO_DEKUBITUS_4=='1')?'Ya':'Tidak';	
    echo $DEKUBITUS_4;
    ?></td>
    </tr>
    <tr>
      <td>Ekstremitas dan badan tidak sesuai usia perkembangan (khusus pasien anak)</td>
      <td><?php
    $DEKUBITUS_5	= ($RESIKO_DEKUBITUS_5=='1')?'Ya':'Tidak';	
    echo $DEKUBITUS_5;
    ?></td>
      <td>Lokasi dekubitus saat ini</td>
      <td><?=$LOKASI_DEKUBITUS?></td>
    </tr>
    <tr>
      <td colspan="4">Jika salah satu jawaban "Ya" lakukan pencegahan risiko decubitus </td>
    </tr>
  </tbody>
</table>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
  <tbody>
    <tr>
      <td width="15%">Gelang Identitas dipasang oleh</td>
      <td width="35%"><?=$PEMASANG_GELANG_IDENTITAS?></td>
      <td width="15%">Warna Gelang</td>
      <td width="35%"><?php $array_item=['Biru Muda'=>'Biru Muda','Merah Muda'=>'Merah Muda']; 
    echo $WARNA_GELANG_IDENTITAS; ?></td>
    </tr>
    <tr>
      <td>Gelang penanda dipasang oleh</td>
      <td><?=$PEMASANG_GELANG_PENANDA?></td>
      <td>Warna Gelang</td>
      <td><?php $array_item=['Merah'=>'Merah','Kuning'=>'Kuning','Ungu'=>'Ungu']; 
     echo str_replace('#',', ',$WARNA_GELANG_PENANDA); ?></td>
    </tr>
  </tbody>
</table>

        </td>
    </tr>
    </table>
<table  width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#dadada"><strong>II. DIAGNOSIS, INTERVENSI DAN IMPLEMENTASI KEBIDANAN</strong> 
			</td>
		</tr>	 
</table>	   
<?php include (APPPATH."Views/rajal/prints/inc.print_askeb.php"); ?>
<?php include (APPPATH."Views/igd/prints/print_asmedis_gd_lanjutan.php"); ?>		
	
<table  width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#dadada"><strong>IV. PEMBERIAN CAIRAN/KONTROL CAIRAN</strong> 
			</td>
		</tr>	 
</table>	
		<?php
	 $qlist = $this->mrajal->qpemberian_cairan($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" cellspacing="0" cellpadding="2" border="1">
  <thead>
    <tr>
      <td width="10%">Tanggal dan Jam</td>
      <td width="40%">Jenis cairan / darah</td>
			<td width="10%">Jumlah Tetesan (tpm)</td>
			<td width="10%">Jumlah yang sudah masuk (cc)</td>
      <td width="25%">Petugas</td>
     
     
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL'];
				 
				 ?></td>
      <td><?=$rlist['JENIS_CAIRAN']?></td>
			 <td><?=$rlist['JUMLAH_TETES']?></td>
			 <td><?=$rlist['JUMLAH_MASUK']?></td>
      <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['PETUGAS_MEDIS']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['PETUGAS_MEDIS']).')'; ?></td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
					<?php } else {
					  echo '<p class="font11">Belum Ada Data</p>';	
	 				}
					?>	
						
<table  width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#dadada"><strong>V. PEMBERIAN OBAT</strong> 
			</td>
		</tr>	 
</table>	
<?php $qlist = $this->mrajal->qpemberian_obat($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" cellspacing="0" cellpadding="2" border="1">
  <thead>
    <tr>
      <td width="10%">Tanggal dan Jam</td>
      <td width="30%">Nama Obat</td>
			<td width="25%">Dosis dan Rute Pemberian</td>
      <td width="25%">Petugas</td>
     
     
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL'];
				
				 ?></td>
      <td><?=$rlist['NAMA_OBAT']?></td>
			 <td><?=$rlist['DOSIS_RUTE']?></td>
      <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['PETUGAS_MEDIS']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['PETUGAS_MEDIS']).')'; ?></td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
					<?php } else {
					  echo '<p class="font11">Belum Ada Data</p>';	
	 				}
					?>			
<table  width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#dadada"><strong>VI. TINDAKAN KOLABORASI</strong> 
			</td>
		</tr>	 
</table>
<?php
	 $qlist = $this->mrajal->qtindakan_kolaborasi($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" cellspacing="0" cellpadding="2" border="1">
  <thead>
    <tr class="bg-teal">
      <td width="10%">Tanggal dan Jam</td>
      <td width="65%">Tindakan Kolaborasi</td>
      <td width="25%">Petugas</td>
     
     
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL']; ?>
				</td>
      <td><?=$rlist['NAMA_TINDAKAN']?></td>
      <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['PETUGAS_MEDIS']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['PETUGAS_MEDIS']).')'; ?></td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
					<?php } else {
					  echo '<p class="font11">Belum Ada Data</p>';	
	 				}
					?>			
<table  width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#dadada"><strong>VII. LEMBAR OBSERVASI</strong> 
			</td>
		</tr>	 
</table>	
			<?php
	 $qlist = $this->mrajal->qlembar_observasi($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
		
	?>					
 <table width="100%" cellspacing="0" cellpadding="2" border="1">
  <thead>
  <tr>
      <td width="10%" rowspan="2">Tanggal dan Jam</td>
      <td colspan="6" align="center">Vital Sign</td>
			 <td colspan="3" align="center">Jumlah / Jenis In Take</td>
				 <td colspan="4" align="center">Jumlah / Jenis Output</td>
				 <td width="10%" rowspan="2" align="center">Balance</td>
			<td width="10%" rowspan="2" align="center">Obat yang di berikan</td>
      <td width="10%" rowspan="2" align="center">Petugas</td>
     
     
    </tr>
		<tr>
      <td width="5%">Tensi</td>
			 <td width="5%">Nadi</td>
			 <td width="5%">RR</td>
				 <td width="5%">Suhu</td>
				 <td width="5%">SPO2</td>
				 <td width="5%">GCS</td>
				

				 <td width="5%">Cairan</td>
				 <td width="5%">Darah</td>
				 <td width="5%">NGT/dll</td>
		
				 <td width="5%">Urine</td>
				 <td width="5%">Muntah</td>
				 <td width="5%">Fases</td>
				 <td width="5%">IWL</td>
			</tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL'];
				
				 ?></td>
    
			<td><?=$rlist['TENSI']?></td>
			<td><?=$rlist['NADI']?></td>
			<td><?=$rlist['RR']?></td>
			<td><?=$rlist['SUHU']?></td>
			<td><?=$rlist['SPO2']?></td>
			<td><?=$rlist['GCS']?></td>
			<td><?=$rlist['CAIRAN']?></td>  
			<td><?=$rlist['DARAH']?></td>
			<td><?=$rlist['NGT']?></td>
			<td><?=$rlist['URINE']?></td>
			  <td><?=$rlist['MUNTAH']?></td>
			  <td><?=$rlist['FESES']?></td>
			  <td><?=$rlist['IWL']?></td>
		  <td><?=$rlist['BALANCE']?></td>	
			<td><?=$rlist['OBAT_DIBERIKAN']?></td>
      <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['PETUGAS_MEDIS']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['PETUGAS_MEDIS']).')'; ?></td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
					<?php } else {
					  echo '<p class="font11">Belum Ada Data</p>';	
	 				}
					?>			
<table  width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#dadada"><strong>VIII. EVALUASI TINDAKAN KEPERAWATAN SAAT PINDAH/PULANG</strong> 
			</td>
		</tr>	 
</table>		
<table border="1" cellpadding="2" cellspacing="0" width="100%">
 
  <tr>
    <td width="20%">Tanggal dan Jam</td>
    <td><?php
      if (trim($TGL_EVALUASI)!='' AND $TGL_EVALUASI!='1970-01-01 07:00:00'): echo $TGL_EVALUASI; endif;
        ?></td>
  </tr>
	 <tr>
    <td colspan="2">Kondisi Pasien Sebelum Pulang / Pindah dari IGD</td>
   
  </tr>
	<tr>
    <td width="20%"><strong>Subyektif</strong></td>
    <td><?=$KONDISI_PASIEN?></td>
  </tr>
	 <tr>
    <td colspan="2"><strong>Obyektif</strong></td>
   
  </tr>
  <tr>
    <td width="20%">GCS</td>
    <td><?php
        echo $GCS_AFTER;
        ?></td>
  </tr>
	 <tr>
        <td width="20%">Jalan Nafas</td>
        <td><?php
        $array_item =['Paten','Snoring','Gurgling','Stridor'];
        echo $JALAN_NAFAS_AFTER;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Pernafasan</td>
        <td><?php
        $array_item =['Normal','Sesak cepat dan dangkal','Gasping','Tidak bernafas'];
        echo $POLA_NAFAS_AFTER;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Sirkulasi</td>
        <td><?php
        $array_item =['Nadi kuat dan regular','Nadi tidak teraba','Nadi cepat dan lemah'];
        echo $SIRKULASI_AFTER;
        ?></td>
    </tr>
			  <tr>
        <td width="20%">Akral</td>
        <td><?php
        $array_item =['Hangat','Dingin'];
        echo $AKRAL_AFTER;
        ?></td>
    </tr>
	 </tr>
			  <tr>
        <td width="20%">Alat</td>
        <td><?php
        echo $ALAT_PERIKSA;
        ?></td>
    </tr>
<tr>
	<td colspan="2">
		<table width="100%" border="1" cellpadding="2" cellspacing="0">
	    <tr>
	      <td width="20%" valign="top">Pemeriksaan Kehamilan</td>
	      <td width="80%">
					<table width="100%" border="1" cellpadding="2" cellspacing="0" >
	       
	          <tr>
	            <td width="15%">Leopold I</td>
	            <td width="35%"><?php
        echo $LEOPOLD_I;
        ?></td>
	            <td width="15%">Leopold II</td>
	            <td width="35%"><?php
          echo $LEOPOLD_II;
        ?></td>
            </tr>
	          <tr>
	            <td>Leopold III</td>
	            <td><?php
         echo $LEOPOLD_III;
        ?></td>
	            <td>Leopold IV</td>
	            <td><?php
         echo $LEOPOLD_IV;
        ?></td>
            </tr>
	          <tr>
	            <td>HIS</td>
	            <td><?php
         echo $HIS;
        ?></td>
	            <td>TBJ</td>
	            <td><?php
        echo $TBJ;
        ?></td>
            </tr>
	          <tr>
	            <td>DJJ</td>
	            <td><?php
        echo $DJJ;
        ?></td>
	            <td>&nbsp;</td>
	            <td>&nbsp;</td>
            </tr>
         
        	</table>
				</td>
      </tr>
	    <tr>
	      <td width="20%">Pemeriksaan Dalam</td>
	      <td width="89%">
					<table width="100%" border="0">

					<tr>
						<td width="15%">V/V</td>
						<td width="85%"><?php echo $VV;?></td>
					</tr>
					<tr>
						<td>VT</td>
						<td><?php
							echo $VT;
							?></td>
					</tr>
					</table>		
</td>
      </tr>
</table>
	</td>
</tr>
  <tr>
    <td colspan="2"><table border="1" cellpadding="2" cellspacing="0" width="100%">
      <tr class="border-bottom">
        <td width="15%">Tekanan Darah</td>
        <td width="30%"><?php
			
          echo 'Sistole : '. $TEKANAN_DARAH_AFTER.' mmHg <br>';
					echo 'Diastole : '.$TEKANAN_DARAH_DIASTOLE_AFTER.' mmHg <br>';	
          ?></td>
        <td width="15%">Suhu</td>
        <td width="30%"><?php
        echo $SUHU_AFTER;
        ?>
          <sup>&deg;</sup>C</td>
      </tr>
      <tr>
        <td>Nadi</td>
        <td><?php
            echo $NADI_AFTER.'  x/menit';
					 echo ' ('; 
					 echo $NADI_NOTE_AFTER=='1'?'Reguler':'Ireguler'; 
					 echo ')';
          ?></td>
        <td>SpO2</td>
        <td><?php
        echo $SPO2_AFTER;
        ?>
%</td>
      </tr>
      <tr>
        <td>RR</td>
        <td><?php
        echo $RR_AFTER;
        ?>
 x/menit</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table>
		</td>	
	</tr>
</table>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
        <tbody>
          <tr>
            <td colspan="3">Early Warning System</td>
           
  </tr>
  <tr>
	<td>National EWS Score : <?php
        echo $NATIONAL_EWS_SCORE;
        ?></td>
	<td>Pedriatic EWS Score : <?php
        echo $PEDRIATIC_EWS_SCORE;
        ?></td>
	<td>Down Score : <?php
        echo $DOWN_SCORE;
        ?></td>	
	</tr>
	
</table>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
    <tr>
      <td width="50%"><strong>Asesmen</strong></td>
			  <td width="50%"><strong>Planning</strong></td>
      
    </tr>
    <tr>
    <td><?php
        echo $EVALUASI_A_AFTER;
        ?></td>
      <td><?php
        echo $EVALUASI_P_AFTER;
        ?></td>
    </tr>

</table>
<table  width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#dadada"><strong>IX. TINDAK LANJUT</strong> 
			</td>
		</tr>	 
</table>
<?php include (APPPATH."Views/rajal/prints/inc.print_tindak_lanjut.php"); ?>		
<table border="1" cellpadding="2" cellspacing="0" width="100%">
  <tbody>
    <tr>
      <td width="20%">Transportasi Pulang</td>
      <td><?php 
				$array_item = ['Kendaraan Pribadi'=>'Kendaraan Pribadi','Ambulance'=>'Ambulance','Kendaraan Jenazah'=>'Kendaraan Jenazah','Lainnya'=>'Lainnya'];
				echo str_replace('|',' : ',$TRANSPORTASI_PULANG); ?></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="20%">Pendidikan kesehatan pasien pulang</td>
      <td width="80%">
		 <?php 
				$array_item = ['Pola makan/minum dan diet'=>'1','Cara konsumsi obat oral'=>'2','Obat non oral'=>'3','Personal hygiene dan perawatan luka'=>'4'];
				echo extract_checkbox_val($EDUKASI_PASIEN,$array_item);
			?>		
</td>
    </tr>
    <tr>
      <td>Berkas yang dibawakan saat pulang / pindah</td>
      <td>
			<?php 
				$array_item = ['Hasil Laboratorium'=>'1','Rontgen/USG/CT Scan/MRI'=>'2','Surat Kontrol'=>'3','Surat Ket. Sakit'=>'4'];
				echo extract_checkbox_val($BERKAS_DIBAWA,$array_item);
			
			?>	
			</td>
    </tr>
  </tbody>
</table>	 
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center" valign="top">
        Kepanjen, <?=date('d-m-Y')?><br>
         Perawat / Bidan,<br>
         <?php
            if ($created_by1!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($created_by1).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($created_by1).')';
            endif; 
			?>
        </td>
    </tr>
</table>
<br>
 <div class="font9"><em>dicetak ke-<?php echo $this->mrajal->asperawat_print_counter($idxpasien,$idxdaftar,$koderm); ?>  oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
      </div>
	 </td>
	</tr>
</tbody>


</table>

</body>
	</html>	