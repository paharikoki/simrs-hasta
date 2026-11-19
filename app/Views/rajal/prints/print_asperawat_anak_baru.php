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
$koderm = 'RM-43c';	
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
  return redirect()->to(base_url('rawatjalan'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
  return  redirect()->to(base_url('rawatjalan'));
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
        return redirect()->to(base_url('rawatjalan'));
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
     $ANAMNESIS	= !empty($rdata['ANAMNESIS']) ? $rdata['ANAMNESIS'] : '';
     $AUTO_ANAMNESIS	= !empty($rdata['AUTO_ANAMNESIS']) ? $rdata['AUTO_ANAMNESIS'] : '';
     $HETERO_ANAMNESIS	= !empty($rdata['HETERO_ANAMNESIS']) ? $rdata['HETERO_ANAMNESIS'] : '';
     $HETERO_ANAMNESIS_DARI	= !empty($rdata['HETERO_ANAMNESIS_DARI']) ? $rdata['HETERO_ANAMNESIS_DARI'] : '';
     $HETERO_ANAMNESIS_HUBUNGAN	= !empty($rdata['HETERO_ANAMNESIS_HUBUNGAN']) ? $rdata['HETERO_ANAMNESIS_HUBUNGAN'] : '';
     $CARA_MASUK	= !empty($rdata['CARA_MASUK']) ? $rdata['CARA_MASUK'] : '';
		 $KDPOLY= !empty($rdata['KDPOLY']) ? $rdata['KDPOLY'] : '';
		 $created_by= !empty($rdata['created_by']) ? $rdata['created_by'] : '';	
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
'LOKASI_NYERI'];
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
'POLA_NAFAS',
'AKRAL',
'KONJUNGTIVA',
'BATUK',
'ENDEMA',
'LUKA_OPERASI',
'LUKA_KRONIS',
'KULIT',
'INTEGRITAS_KULIT',
'TURGOR',
'LAIN_LAIN',
'PEMERIKSAAN_PENUNJANG',
'EDUKASI_PASIEN',
'BERKAS_DIBAWA',
'BERKAS_KETERANGAN',
'KETERGANTUNGAN'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						

$_arrvar_perawat_anak =['FLACC_WAJAH','FLACC_KAKI','FLACC_AKTIFITAS','FLACC_MENANGIS','FLACC_BERSUARA','FLACC_SKOR','RIWAYAT_IMUNISASI','VAKSIN_ULANG','MINUM_ASI','TUMBUH_KEMBANG'];
foreach ( $_arrvar_perawat_anak as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	

$_arrvar_perawat =['OBYEKTIF_LAIN',
	'PENUNJANG_RADIOLOGI',
	'PENUNJANG_ECG',
	'PLANNING'];	
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
	endforeach;		
		
	      $TGL_KONTROL =!empty($rdata['TGL_KONTROL']) ? date('d-m-Y',strtotime($rdata['TGL_KONTROL'] )): '';
		  $tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
      $jam_mulai =  !empty($rdata['jam_mulai']) ? date('H:i:s',strtotime($rdata['jam_mulai'])) : '';
	     $jam_selesai =  !empty($rdata['jam_selesai']) ? date('H:i:s',strtotime($rdata['jam_selesai'])) : '';

        
           include APPPATH.'Views/inc.header_label.php'; ?>

 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       RM-43a &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>ASESMEN KEPERAWATAN RAWAT JALAN ANAK</strong></span> 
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
      <td width="40%">: <?=$nama_kamar?></td>
			<td width="10%">Tgl MRS</td>
      <td>: <?=dateformatindo($tgl_mrs,92)?></td>
    </tr>
  </tbody>
</table>
<table  width="100%" cellspacing="0" cellpadding="2">
		<tr>
			<td width="20%"><strong>DIISI OLEH PERAWAT</strong></td>
			<td>Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                  <?php
								 $qd = $this->mrajal->perawat_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['created_by'])=='0' && session()->get('idprofesi')=='6') {
									    echo session()->get('nama');
									 } else if (trim($rd['created_by'])!='0') {
										echo $this->simrs->get_nama_karyawan($rd['created_by']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='6') { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Perawat Yang Menangani';
									  }
								  }
								 ?>
                           
            
			</td>
		</tr>	 
</table>	 
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">

    <tr>
        <td colspan="2" class="font12 bold"><strong>Anamnesis</strong></td>
    </tr>
	<tr>
        <td width="20%">Jenis Kasus</td>
		<td><?php if ($KASUS_BL_PERAWAT==1) echo 'Baru'; else echo 'Lama'; ?></td>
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
	 <tr>
        <td width="20%">Minum ASI</td>
        <td><?php 
       	echo str_replace(['0','1|'],['Tidak','Ya, sampai usia : '],$MINUM_ASI);
        if ($MINUM_ASI!='0') :
					echo ' bln/thn';
				endif;	
				?>	
					</td>
    </tr>
	<tr>
        <td width="20%">Kelainan Tumbuh Kembang</td>
        <td><?php 
      	echo str_replace(['0','1|'],['Tidak','Ya, jelaskan : '],$TUMBUH_KEMBANG);
        ?>
				</td>
    </tr>
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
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
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
    <td valign="top" width="20%">Riwayat Imunisasi</td>
    <td valign="top"><?php
	   	 $array_item = ['DPT I'=>'1','DPT II'=>'2','DPT III'=>'3','BCG'=>'4','MMR'=>'5','HIB'=>'6','Influenza'=>'7','Thypus'=>'8','Varicella'=>'9','Polio I'=>'10','Polio II'=>'11','Polio III'=>'12','Campak'=>'13','Hepatitis I'=>'14','Hepatitis II'=>'15','Hepatitis III'=>'16'];
				
        echo  extract_checkbox_val($RIWAYAT_IMUNISASI,$array_item);
        ?>  </td>
  </tr>
	<tr>
    <td valign="top" width="20%">Vaksin Ulang</td>
    <td valign="top"><?php
	 			$array_item=['0'=>'Tidak','1'=>'Ya']; 
			 echo str_replace(['0','1|'],['Tidak','Ya : '],$VAKSIN_ULANG);
       
        ?>  </td>
  </tr>
    </table>
		<?php include (APPPATH."Views/rajal/prints/inc.print_ttv.php"); ?>		
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">

    <tr>
        <td width="20%">Pola Nafas</td>
        <td><?php
       
        echo $POLA_NAFAS;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Akral</td>
        <td><?php
        
        echo $AKRAL;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Konjungtiva</td>
        <td><?php
        
        echo $KONJUNGTIVA;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Batuk</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Tidak Produktif','2'=>'Ya, Produktif, warna dahak']; 
		   if ($BATUK=='0' OR $BATUK=='1') { 
            echo @$array_item[$BATUK]; 
        } 
				else if ($BATUK!='0' OR $BATUK!='1' OR $BATUK!='') {	
				$_arr = explode('|',@$BATUK);	
        echo $array_item[@$_arr[0]]; echo ': '.@$_arr[1]; } 
        	
					else {
            echo ''; 
        } ?></td>
    </tr>
    <tr>
        <td width="20%">Edema</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Lokasi']; 
				 echo str_replace(['0','1|'],['Tidak','Ya, Lokasi : '],$ENDEMA);
        ?></td>
    </tr>
    <tr>
        <td width="20%">Luka Operasi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ada, Lokasi']; 
					 echo str_replace(['0','1|'],['Tidak','Ada, Lokasi : '],$LUKA_OPERASI);
         ?></td>
    </tr>
    <tr>
        <td width="20%">Luka Kronis</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Lokasi, Kondisi ( Bau, Infeksi )']; 
						 echo str_replace(['0','1|'],['Tidak','Ya, Lokasi, Kondisi ( Bau, Infeksi ) : '],$LUKA_KRONIS);
         ?></td>
    </tr>
    <tr>
        <td width="20%">Kulit</td>
        <td><?php
        $array_item =['Tidak Ada Kelainan','Ikterik','Hiperpigmen','Sianosis','Pucat','Kemerahan'];
        echo $KULIT;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Integritas Kulit</td>
        <td><?php
        $array_item =['Baik','Kering','Lecet'];
        echo $INTEGRITAS_KULIT;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Turgor</td>
        <td><?php
       
        echo $TURGOR;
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
        if ($umur_th_only < 14) {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/wong-baker-faces-scale.png" class="img-fluid text-center">';
        } else {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/Skala-Nyeri-FIX.jpg" class="img-fluid text-center">';
        }
        ?>
        <div id="adanyeri">
					 <?php
        if ($umur_th_only < 3) { ?>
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
        <td colspan="2"><strong>Skrining Nutrisional dengan Strong Kid</strong>
          <table border="1" cellpadding="2" cellspacing="0" width="100%">
            <tr>
              <td>No</td>
              <td>Parameter</td>
              <td>Skor</td>
            </tr>
            <tr>
              <td>1</td>
              <td>Apakah pasien tampak kurus? <br>
                <?php
       				    $array_item=['Tidak'=>'0','Ya'=>'1']; 
       					
								echo extract_radio_single($RESIKO_MALNUTRISI_1, $array_item);
							
									?></td>
              <td><span id="skor_malnutrisi_1">
                <?=$RESIKO_MALNUTRISI_1?>
              </span></td>
            </tr>
            <tr>
              <td>2</td>
              <td>Apakah terdapat penurunan berat badan selama satu bulan terakhir? (Berdasarkan penilaian obyektif data berat badan bila ada atau penilaian subyektif orang tua pasien atau untuk bayi < 1 tahun berat badan tidak naik selama 3 bulan terakhir) <br>
                <?php  $array_item=['Tidak'=>'0','Ya'=>'1']; 
       					
								echo extract_radio_single($RESIKO_MALNUTRISI_2, $array_item);
									?></td>
              <td><span id="skor_malnutrisi_2">
                <?=$RESIKO_MALNUTRISI_2?>
              </span></td>
            </tr>
            <tr>
              <td>3</td>
              <td>Apakah terdapat salah satu dari kondisi ini? (Diare >= 5 kali/hari dan muntah > 3 kali/hari dalam seminggu terakhir atau asupan makanan berkurang selama 1 minggu terakhir) <br>
                <?php  $array_item=['Tidak'=>'0','Ya'=>'1']; 
								echo extract_radio_single($RESIKO_MALNUTRISI_3, $array_item);
       					
									?></td>
              <td><span id="skor_malnutrisi_3">
                <?=$RESIKO_MALNUTRISI_3?>
              </span></td>
            </tr>
            <tr>
              <td>4</td>
              <td>Apakah terdapat penyakit atau keadaan yang mengakibatkan pasien berisiko mengalami malnutrisi? <br>
                <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
       					if ($RESIKO_MALNUTRISI_4=='0') {
       						echo 'Tidak (0)';
								} else { 
									echo  'Ya (1), ';
									$array_item = ['DM'=>'1','CKD'=>'2','CVA'=>'3','Jantung'=>'4','Kemoterapi'=>'5','Geriatri'=>'6','Imunitas menurun'=>'7'];
									echo extract_checkbox_val($RESIKO_MALNUTRISI_PENYAKIT,$array_item); 
								}
										?>
                <br>
                <strong class="text-sm text-red">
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
                </div 
                <br></td>
              <td><span id="skor_malnutrisi_4">
                <?=$RESIKO_MALNUTRISI_4?>
              </span></td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>Total Skor</td>
              <td><div id="total_skor_gizi">
                <?=$RESIKO_MALNUTRISI_SKOR?>
              </div>
                <input type="hidden" value="<?=$RESIKO_MALNUTRISI_SKOR?>" name="txtgizi_skor" id="txtgizi_skor"></td>
            </tr>
            <tr>
              <td></td>
              <td> Kesimpulan : <strong class="text-sm text-red">
                <div id="gizi_kesimpulan">
                  <?php
	if ($RESIKO_MALNUTRISI_SKOR==0) {
	  echo 'Risiko Rendah';								 
	} else if ($RESIKO_MALNUTRISI_SKOR>=1 && $RESIKO_MALNUTRISI_SKOR<=3) {
	  echo 'Risiko Sedang';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=4 && $RESIKO_MALNUTRISI_SKOR<=5) {
		 echo 'Risiko Tinggi';	
	} else {
		echo '';
	}  

	?>
                </div>
              </strong></td>
              <td></td>
            </tr>
          </table></td>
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
              <td><strong class="text-sm text-red">
                <div id="resiko_jatuh_skor">
                  <?php
	if ($RESIKO_JATUH_SKOR==1) {
		 echo 'Risiko Rendah';	
	  
	} else  if ($RESIKO_JATUH_SKOR==2) {
	   
		 echo 'Risiko Tinggi';	
	}  else if ($RESIKO_JATUH_SKOR==0 && $RESIKO_JATUH_SKOR!='') {
	  echo 'Tidak Berisiko';	
	}  
	?>
                </div>
              </strong></td>
            </tr>
          </table></td>
    </tr>
    </table>
<?php include (APPPATH."Views/rajal/prints/inc.print_penunjang_perawat.php"); ?>
<?php include (APPPATH."Views/rajal/prints/inc.print_askep_1.php"); ?>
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
		<tr>
		<td>Tanggal Kontrol 
			</td>
				<td><?php 
				echo @$TGL_KONTROL;
				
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
            if ($created_by!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($created_by).'</p>';			 
              echo '('.$this->simrs->get_nama_karyawan($created_by).')';
            endif; 
			?>
        </td>
    </tr>
</table><br>
 <div class="font9"><em>dicetak ke-<?php echo $this->mrajal->asperawat_print_counter($idxpasien,$idxdaftar,$koderm); ?> oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
      </div>
	 </td>
	</tr>
</tbody>


</table>

</body>
	</html>	