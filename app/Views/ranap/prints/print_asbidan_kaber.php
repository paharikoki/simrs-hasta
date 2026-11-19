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
$koderm = 'RM-43b';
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
        $namapx = $rpx[0]['NAMA'];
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
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
   $this->mrajal->update_printcounter_asesmen('t_diagnosakep_ranap',$idxdaftar,$koderm);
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
$sql1 = $this->mranap->asbidan($idxpasien,$idxdaftar,$koderm);		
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
		'EVALUASI_P','DIAGNOSIS_KEB'];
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
'LAIN_LAIN',
'PEMERIKSAAN_PENUNJANG',
'EDUKASI_PASIEN',
'BERKAS_DIBAWA',
'BERKAS_KETERANGAN',
'KETERGANTUNGAN'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;
						
$_arrvar_perawat =['BB_SEBELUM_HAMIL',
'SPR_1',
'SPR_2',
'SPR_3',
'SPR_4',
'SPR_5',
'SPR_6',
'SPR_7',
'SPR_8',
'SPR_9',
'SPR_10',
'SPR_11',
'SPR_12',
'SPR_13',
'SPR_14',
'SPR_15',
'SPR_16',
'SPR_17',
'SPR_18',
'SPR_19',
'SPR_20',
'SPR_21',
'SPR_22',
'SPR_SKOR',
'SPR_KESIMPULAN',
'RIWAYAT_KEHAMILAN_DULU',
'HAID_DIUSIA',
'HPHT',
'USIA_KEHAMILAN',									 
'POLA',
'MENIKAH_USIA',
'MENIKAH_PERTAMA',
'NAMA_SUAMI',
'TGL_LAHIR_SUAMI',
'RIWAYAT_KONTRASEPSI',
'ANC',
'TEMPAT',
'MASALAH',
'LEOPOLD_I',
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
						
			    $TGL_KONTROL =!empty($rdata['TGL_KONTROL']) ? date('d-m-Y',strtotime($rdata['TGL_KONTROL'] )): '';			
	    $tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): curdate();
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
           <span class="font14" align="center"><strong><u>ASESMEN KEBIDANAN<u></strong></span> 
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
      <td width="10%">Ruang / NOTT</td>
      <td width="40%">: <?=$namakamar?> / <?=$nott?></td>
			<td width="10%">Tgl MRS Awal</td>
      <td>: <?=dateformatindo($tgl_masukrs_awal)?></td>
    </tr>
  </tbody>
</table>
<table  width="100%" cellspacing="0" cellpadding="2">
		<tr>
			<td width="20%"><strong>DIISI OLEH BIDAN</strong></td>
			<td>Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
            <?php
								 $qd = $this->mrajal->perawat_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['created_by'])=='0' && session()->get('idprofesi')=='3') {
									    echo session()->get('nama');
									 } else if (trim($rd['created_by'])!='0') {
											
									  echo $this->simrs->get_nama_karyawan($rd['created_by']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='3') { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Bidan Yang Menangani';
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
        <td width="20%">Riwayat Kehamilan, Persalinan, Nifas yang lalu</td>
        <td><?php
        echo $RIWAYAT_KEHAMILAN_DULU;
        ?></td>
    </tr>
	<tr>
        <td width="20%">Riwayat Haid</td>
        <td>
		     <table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tbody>
    <tr>
      <td width="10%">Menarche Umur</td>
      <td>&nbsp;
        <?php
        echo $HAID_DIUSIA;
        ?>
        tahun</td>
    </tr>
    <tr>
      <td>HPHT</td>
      <td><?php
        echo $HPHT;
        ?>&nbsp; Usia Kehamilan : <?=$USIA_KEHAMILAN?> minggu</td>
    </tr>
    <tr>
      <td>Pola</td>
      <td><?php
        echo $POLA;
        ?></td>
    </tr>
  </tbody>
</table>
		</td>
    </tr>
    <tr>
        <td width="20%">Riwayat Perkawinan</td>
      <td><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tbody>
    <tr>
      <td width="15%">Menikah</td>
      <td width="35%">&nbsp; <?php
        echo $MENIKAH_USIA;
        ?>
        tahun</td>
      <td width="15%">Umur pertama menikah</td>
      <td width="35%">&nbsp;
        <?php
        echo $MENIKAH_PERTAMA;
        ?>
        tahun</td>
    </tr>
    <tr>
      <td>Nama Suami</td>
      <td><?php
        echo $NAMA_SUAMI;
        ?></td>
      <td>Tgl Lahir Suami</td>
      <td><?php
        echo $TGL_LAHIR_SUAMI;
        ?></td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
	 <tr>
        <td width="20%">Riwayat Penggunaan Alat Kontrasepsi</td>
        <td><?php 
      
				$array_item = ['Tidak'=>'0','Suntik'=>'1','Pil'=>'2','IUD'=>'3'];
				echo extract_checkbox_val($RIWAYAT_KONTRASEPSI,$array_item)
			  ?></td>
  </tr>
	 <tr>
        <td width="20%">Riwayat Kehamilan Saat ini</td>
        <td>
		    <table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tbody>
    <tr>
      <td width="15%">ANC</td>
      <td width="35%">&nbsp; <?php
        echo $ANC;
        ?>
        kali</td>
      <td width="15%">Tempat</td>
      <td width="35%"><?php
        echo $TEMPAT;
        ?></td>
    </tr>
    <tr>
      <td>Masalah</td>
      <td><?php
        echo $MASALAH;
        ?></td>
      <td></td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
		    </td>
  </tr>
    <tr>
        <td width="20%">Alergi</td>
        <td><?php 
       
        echo str_replace(['0','1|'],['Tidak','Ya : '],$RIWAYAT_ALERGI); ?></td>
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
		<?php include (APPPATH."Views/rajal/prints/inc.print_ttv.php"); ?>		
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
 
	<tr>
                    <td width="20%">Berat Badan Sebelum Hamil</td>
                    <td><?php
        echo $BB_SEBELUM_HAMIL;
        ?> Kg</td>
                
              </tr>
  </table>
		<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
	  <tbody>
	    <tr>
	      <td width="20%" valign="top">Pemeriksaan Kehamilan</td>
	      <td width="80%"><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
	        <tbody>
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
          </tbody>
        </table></td>
      </tr>
	    <tr>
	      <td width="20%">Pemeriksaan Dalam</td>
	      <td width="89%"><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tbody>
    <tr>
      <td width="15%">V/V</td>
      <td width="85%"><?php
        echo $VV;
        ?></td>
    </tr>
    <tr>
      <td>VT</td>
      <td><?php
        echo $VT;
        ?></td>
    </tr>
  </tbody>
</table>
</td>
      </tr>
    </tbody>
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
        </table>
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

        </td>
    </tr>
    </table>
		 <table border="1" cellpadding="2" cellspacing="0" width="100%">
    <tr>
        <td colspan="3"><strong>SPR (Score Pudji Rochyati)</strong></td>
     </tr>
		  <tr>
        <td width="7%" align="center">No</td>
		    <td width="80%" align="center">Masalah dan Faktor Resiko</td>
			  <td width="13%" align="center">Skor</td>
    </tr>
		  <tr>
		    <td>1</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr1" id="selspr1" class="required" value="2" data-skor="2" <?=get_checked($SPR_1,'2')?>> Skor awal ibu hamil ( 2 )</label> </td>
		    <td><span id="skor_spr1"><?=$SPR_1?></span></td>
     </tr>
		  <tr>
		    <td>2</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr2" id="selspr2" class="" value="4"  data-skor="4" <?=get_checked($SPR_2,'4')?>> Terlalu muda, hamil ke 1&lt;16 tahun ( 4 )</label></td>
		    <td><span id="skor_spr2"><?=$SPR_2?></span></td>
     </tr>
		  <tr>
		    <td>3</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr3" id="selspr3" class="" value="4"  data-skor="4" <?=get_checked($SPR_3,'4')?>> Terlalu tua, hamil ke 1 &gt; 35 tahun ( 4 )</label></td>
		    <td><span id="skor_spr3"><?=$SPR_3?></span></td>
     </tr>
		  <tr>
		    <td>4</td>
		    <td>
					<label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr4" id="selspr4" class="" value="4"  data-skor="4" <?=get_checked($SPR_4,'4')?>> Terlalu lambat hamil 1, kawin&gt; 4 th ( 4 )</label>
					</td>
		    <td><span id="skor_spr4"><?=$SPR_4?></span></td>
     </tr>
		  <tr>
		    <td>5</td>
		    <td>	<label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr5" id="selspr5" class="" value="4"  data-skor="4" <?=get_checked($SPR_5,'4')?>> Terlalu lama hamil lagi&gt;10 th ( 4 )</label></td>
		    <td><span id="skor_spr5"><?=$SPR_5?></span></td>
     </tr>
		  <tr>
		    <td>6</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr6" id="selspr6" class="" value="4"  data-skor="4" <?=get_checked($SPR_6,'4')?>> Terlalu cepat hamil lagi&lt;2 th ( 4 )</label></td>
		    <td><span id="skor_spr6"><?=$SPR_6?></span></td>
     </tr>
		  <tr>
		    <td>7</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr7" id="selspr7" class="" value="4"  data-skor="4" <?=get_checked($SPR_7,'4')?>> Terlalu banyak anak , 4/lebih ( 4 )</label></td>
		    <td><span id="skor_spr7"><?=$SPR_7?></span></td>
     </tr>
		  <tr>
		    <td>8</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr8" id="selspr8" class="" value="4"  data-skor="4" <?=get_checked($SPR_8,'4')?>> Terlalu tua, umur&gt; 35 th ( 4 )</label></td>
		    <td><span id="skor_spr8"><?=$SPR_8?></span></td>
     </tr>
		  <tr>
		    <td>9</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr9" id="selspr9" class="" value="4"  data-skor="4" <?=get_checked($SPR_8,'4')?>> Terlalu pendek&lt; 145 cm ( 4 )</label></td>
		    <td><span id="skor_spr9"><?=$SPR_9?></span></td>
     </tr>
		  <tr>
		    <td>10</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr10" id="selspr10" class="" value="4"  data-skor="4" <?=get_checked($SPR_5,'4')?>> Pernah gagal kehamilan ( 4 )</label></td>
		    <td><span id="skor_spr10"><?=$SPR_10?></span></td>
     </tr>
		  <tr>
		    <td>11</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr11" id="selspr11" class="" value="4"  data-skor="4" <?=get_checked($SPR_11,'4')?>> Pernah melahir kandungan: ( 4 )</label>
          <br>
          a. Tarikan tang/vakum<br>
          b.Uri dirogoh<br>
          c. Diberi infus / transfusi     <br>
</td>
		    <td><span id="skor_spr11"><?=$SPR_11?></span></td>
     </tr>
		  <tr>
		    <td>12</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr12" id="selspr12" class="" value="8"  data-skor="8" <?=get_checked($SPR_12,'8')?>> Pernah operasi sesar ( 8 )</label></td>
		    <td><span id="skor_spr12"><?=$SPR_12?></span></td>
     </tr>
		  <tr>
		    <td>13</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr13" id="selspr13" class="" value="4"  data-skor="4" <?=get_checked($SPR_13,'4')?>> Penyakit pada ibu hamil : ( 4 )</label><br>
		      a. Kurang darah<br>
		      b. Malaria<br>
		      c. TBC Paru<br>
		      d. Payah jantung<br>
		      e. Kencing manis (diabetes)<br>
		      f. Penyakit menular seksual</td>
		    <td><span id="skor_spr13"><?=$SPR_13?></span></td>
     </tr>
		  <tr>
		    <td>14</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr14" id="selspr14" class="" value="4"  data-skor="4" <?=get_checked($SPR_14,'4')?>> Bengkak pada muka / tungkai dan tekanan darah tinggi ( 4 )</label></td>
		    <td><span id="skor_spr14"><?=$SPR_14?></span></td>
     </tr>
		  <tr>
		    <td>15</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr15" id="selspr15" class="" value="4"  data-skor="4" <?=get_checked($SPR_15,'4')?>> Hamil kembar atau lebih ( 4 )</label></td>
		    <td><span id="skor_spr15"><?=$SPR_15?></span></td>
     </tr>
		  <tr>
		    <td>16</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr16" id="selspr16" class="" value="4"  data-skor="4" <?=get_checked($SPR_16,'4')?>> Hamil kembar air (hydramnion) ( 4 )</label></td>
		    <td><span id="skor_spr16"><?=$SPR_16?></span></td>
     </tr>
		  <tr>
		    <td>17</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr17" id="selspr17" class="" value="4"  data-skor="4" <?=get_checked($SPR_17,'4')?>> Bayi mati dalam kandungan ( 4 )</label></td>
		    <td><span id="skor_spr17"><?=$SPR_17?></span></td>
     </tr>
		  <tr>
		    <td>18</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr18" id="selspr18" class="" value="4"  data-skor="4" <?=get_checked($SPR_18,'4')?>> Kehamilan lebih bulan ( 4 )</label></td>
		    <td><span id="skor_spr18"><?=$SPR_18?></span></td>
     </tr>
		  <tr>
		    <td>19</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr19" id="selspr19" class="" value="8"  data-skor="8" <?=get_checked($SPR_19,'8')?>> Letak sungsang ( 8 )</label></td>
		    <td><span id="skor_spr19"><?=$SPR_19?></span></td>
     </tr>
		  <tr>
		    <td>20</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr20" id="selspr20" class="" value="8"  data-skor="8" <?=get_checked($SPR_20,'8')?>> Letak lintang ( 8 )</label></td>
		    <td><span id="skor_spr20"><?=$SPR_20?></span></td>
     </tr>
		  <tr>
		    <td>21</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr21" id="selspr21" class="" value="8"  data-skor="8" <?=get_checked($SPR_21,'8')?>> Perdarahan dalam kehamilan ini ( 8 )</label></td>
		    <td><span id="skor_spr21"><?=$SPR_21?></span></td>
     </tr>
		  <tr>
		    <td>22</td>
		    <td><label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selspr22" id="selspr22" class="" value="8"  data-skor="8" <?=get_checked($SPR_22,'8')?>> Preek lampsia berat / kejang-kejang ( 8 )</label></td>
		    <td><span id="skor_spr22"><?=$SPR_22?></span></td>
     </tr>
		  <tr>
		    <td>&nbsp;</td>
		    <td>Total Skor</td>
		    <td><span id="total_skor_spr"><?=$SPR_SKOR?></span>
				  <?=hidden_('txttotal_skor_spr', $SPR_SKOR)?>
					<?=hidden_('txtspr_kesimpulan', $SPR_KESIMPULAN)?>
				</td>
     </tr>
		  <tr>
		    <td>&nbsp;</td>
		    <td>Kesimpulan</td>
				<td>	<strong class="text-sm text-red">
<div id="spr_kesimpulan">
    <?php
	if ($SPR_SKOR<=6 && $SPR_SKOR!='') {
	  echo 'Resiko Rendah';	
	} else if ($SPR_SKOR>6) {
		 echo 'Resiko Tinggi';	
	} else {
		echo '';
	}  

	?>
    </div></strong></td>
     </tr>
		 
</table> 
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
        <td  width="50%">Lain-lain</td>
			<td   width="50%">Pemeriksaan Penunjang</td>
    </tr>
    <tr valign="top">
        <td >
				
					<?php
        echo $LAIN_LAIN;
        ?></td>
			 <td>
				
				 <?php
        echo $PEMERIKSAAN_PENUNJANG;
        ?></td>
    </tr>
    </table>
   
<?php include (APPPATH."Views/rajal/prints/inc.print_askeb.php"); ?>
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
		<!-- <tr>
		<td>Tanggal Kontrol 
			</td>
				<td><?php 
				echo date_empty_1970(@$TGL_KONTROL);
				
			?>	
			</td>
		</tr> -->
  </tbody>
</table>	 
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center" valign="top">
         Kepanjen, <?=dateformatindo($tanggal_diag,71)?><br>
         Bidan,<br>
         <?php
            if ($created_by!='') :
                echo '<p>'.$this->simrs->dsp_ttd_large($created_by).'</p>';			 
                echo '('.$this->simrs->get_nama_karyawan($created_by).')';
            endif; 
			?>
        </td>
    </tr>
</table>
<br>
 <div class="font9"><em>dicetak ke-<?php echo $this->mranap->asperawat_print_counter($idxpasien,$idxdaftar,$koderm); ?>   oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
      </div>
	 </td>
	</tr>
</tbody>


</table>

</body>
</html>	