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
$koderm = 'RM-43n';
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
      $kddokter =  $rpx[0]['KDDOKTER'];
      $dpjp =  $rpx[0]['DPJP'];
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
	WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");		
     foreach ($sql1->getResultArray() as $rdata);
     $total_rows = $sql1->getNumRows();
     $id_diagnosakep	= !empty($rdata['id_diagnosakep']) ? $rdata['id_diagnosakep'] : '';
$_arrvar_perawat = ['id_kategori','id_diagnosis','id_penyebab','id_gejala','id_kriteria_luaran','id_kriteria_hasil','id_int_observasi','id_int_terapeutik','id_int_edukasi','id_int_kolaborasi','id_imp_observasi','id_imp_terapeutik','id_imp_edukasi','id_imp_kolaborasi']; 	

	 foreach ( $_arrvar_perawat as $val) :  
	 	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
   endforeach;
						
     $KASUS_BL_PERAWAT = !empty($rdata['KASUS_BL'])?$rdata['KASUS_BL']:'';
     $CARA_MASUK	= !empty($rdata['CARA_MASUK']) ? $rdata['CARA_MASUK'] : $cara_masuk;
		 $KDPOLY= !empty($rdata['KDPOLY']) ? $rdata['KDPOLY'] : '';
		 $created_by= !empty($rdata['created_by']) ? $rdata['created_by'] : '';	
		 $ID_DETAIL= !empty($rdata['ID_DETAIL']) ? $rdata['ID_DETAIL'] : '';	
     $DPJP 	 = !empty($rdata['DPJP']) ? $rdata['DPJP'] :$dpjp;			
						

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
'RESIKO_JATUH_SKOR'];
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
												
	
$_arrvar_perawat =[
'STATUS_HAMIL',
'HAMIL_G',
'HAMIL_P',
'HAMIL_AB',
'USIA_KEHAMILAN',
'HPHT',
'LUKA_OPERASI',
'LAIN_LAIN',
'PEMERIKSAAN_PENUNJANG',
'KETERGANTUNGAN'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;			
						
$_arrvar_perawat_kemo =['SIKLUS_KEMOTERAPI',
'PENUNJANG_PENDUKUNG',
'RIWAYAT_OPERASI',
'RIWAYAT_RADIOTERAPI',
'RIWAYAT_KEMOTERAPI',	
'REAKSI_KEMOTERAPI',
'MENSTRUASI',
'KARNOFSKY_DESKRIPSI',
'KARNOFSKY_SKOR',
'JENIS_OBAT',
'PEMASANGAN_ALAT',	
'PROTOKOL_KEMOTERAPI'];
foreach ( $_arrvar_perawat_kemo as $val) :  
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
			$TGL_OBAT_KEMOTERAPI = 	!empty($rdata['TGL_OBAT_KEMOTERAPI']) ? date('d-m-Y',strtotime($rdata['TGL_OBAT_KEMOTERAPI'] )):'';		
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
           <span class="font14" align="center"><strong><u>ASESMEN KEMOTERAPI<u></strong></span> 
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
			<td>DPJP</td>
			<td>
      <?php   echo $this->simrs->get_nama_karyawan($DPJP); ?>
				
		  </td>
		</tr>
	 <tr>
			<td>Kemo & Siklus Ke</td>
			<td>
				 <?php echo $SIKLUS_KEMOTERAPI; ?>
				
		  </td>
		</tr>
	  <tr>
        <td width="20%">Hasil Pemeriksaan penunjang lain yang mendukung diagnosa medis</td>
        <td width="80%"><?php
					$array_item =['PA'=>'1','Imunohistokimia'=>'2','Laboratorium'=>'3','Radiologi'=>'4'];
        echo  extract_checkbox_val($PENUNJANG_PENDUKUNG,$array_item);
        ?>
       </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Operasi</td>
        <td><?php
   
					echo str_replace(['0','1|'],['Tidak','Ya, Kapan & Jenis Operasi : '],$RIWAYAT_OPERASI);
       
        ?></td>
    </tr>
    <tr>
        <td width="20%">Luka Operasi</td>
        <td><?php
       
				echo str_replace(['0','1|'],['Tidak','Ada, Kondisi : '],$LUKA_OPERASI);
       
        ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Radioterapi</td>
        <td><?php
      
				echo str_replace(['0','1|'],['Tidak','Ya, Kapan & Jenis : '],$RIWAYAT_RADIOTERAPI);
        ?></td>
    </tr>
	 <tr>
        <td width="20%">Riwayat Kemoterapi</td>
        <td><?php
    			echo str_replace(['0','1|'],['Tidak','Ya, Kapan & Jenis : '],$RIWAYAT_KEMOTERAPI);
        		
        ?></td>
    </tr>
    <tr>
        <td width="20%">Reaksi Kemoterapi / Radioterapi sebelumnya</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ada, Sebutkan']; 
					echo str_replace(['0','1|'],['Tidak','Ada, Sebutkan : '],$REAKSI_KEMOTERAPI);
         ?></td>
    </tr>
</table>	
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  
	<tr>
      <td width="20%">Saat ini Menstruasi</td>
      <td width="80%">
		 <?php 
		
				if ($MENSTRUASI=='1') echo 'Ya'; else echo 'Tidak'; ; 
			?>		
			</td>
    </tr>
</table>
<?php if ($rpx[0]['JENISKELAMIN']=='P') : ?>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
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
			HPHT :<?php
        echo $HPHT;
        ?>  &nbsp; &nbsp; 
Usia Kehamilan : <?php
        echo $USIA_KEHAMILAN;
        ?> 
mgg, &nbsp; 
  
    </div></td>
  </tr>
    </table>
<?php endif; ?>    
	<?php include (APPPATH."Views/rajal/prints/inc.print_ttv.php"); ?>	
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
			 <td><strong>Karnofsky Score</strong>
		   <?php 
			$array_item=['Normal, tidak ada keluhan'=>'100','Dapat mengerjakan aktivitas normal, mempunyai keluhan minor atau tanda dari suatu penyakit'=>'90','Dapat melakukan aktivitas normal dengan usaha'=>'80','Dapat melayani diri sendiri, tidak dapat melakukan aktvitas normal atau kerja aktif'=>'70','Membutuhkan bantuan sesekali, tetapi mampu merawat sebagian besar kebutuhan pribadi'=>'60','Lebih sering membutuhkan bantuan dan perlu perawatan'=>'50','Membutuhkan bantuan khusus, cacat'=>'40','Membutuhkan perawatan di RS tetapi tidak ada ancaman kematian'=>'30','Sakit berat, memerlukan perawatan RS, memerlukan bantuan terapi aktif'=>'20','Terancam kematian'=>'10','Mati'=>'0'];  
			
			?>
			
				<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tbody>
						<tr>
							<td width="90%">Deskripsi</td>
							<td width="10%">Skala (%)</td>
						</tr>
						<?php
						$i=1;
						 $_arr = explode('#',$KARNOFSKY_DESKRIPSI);
						foreach ($array_item as $key => $val_) :
						
		        $sel = (in_array( $val_,$_arr,true))?' 	&#10004;':'';
						$skala = (in_array($val_,$_arr,true)) ?$val_:''; 
							
						?>
						<tr>
							<td><?php 
			echo $key.' ('.$val_.')  &nbsp; '.$sel;
								?>
								</td>
							<td><span id="karnofsky_skala_<?=$i?>"> <?=$skala?>
						  </span></td>
						</tr>
						<?php $i++; endforeach;	?>	
						<tr>
							<td>Total</td>
							<td><span id="karnofsky_skor"><?=$KARNOFSKY_SKOR?></span>
							<?=hidden_('txtkarnofsky_skor',$KARNOFSKY_SKOR)?>
							</td>
						</tr>
						<tr>
							<td>Kesimpulan : <strong><span id="karnofsky_kesimpulan" class="text-red">
								<?php if ($KARNOFSKY_SKOR >'60') echo 'Dapat dilakukan Tindakan Kuratif'; else echo 'Perbaikan Kondisi'; ?></span></strong></td>
							<td></td>
						</tr>
					</tbody>
				</table>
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
        <td colspan="2">&nbsp;</td>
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
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
        <td  width="50%">Lain-lain</td>
			<td   width="50%">Pemeriksaan Penunjang</td>
    </tr>
    <tr>
        <td ><?php
        echo $LAIN_LAIN;
        ?></td>
			 <td><?php
        echo $PEMERIKSAAN_PENUNJANG;
        ?></td>
    </tr>
    </table>
		<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tbody>
		<tr>
      <td class="bg-teal" colspan="2">Persiapan Pemberian Obat Kemoterapi</td>
		</tr>	
    <tr>
      <td width="20%">Tanggal pemberian obat kemoterapi</td>
      <td width="80%">
		 <?php 
				echo date_empty_1970($TGL_OBAT_KEMOTERAPI);
			?>	
			</td>
    </tr>
		 <tr>
      <td width="20%">Jenis Obat</td>
      <td width="80%">
		 <?php 
				echo $JENIS_OBAT;
			?>		
			</td>
    </tr>
		 <tr>
      <td width="20%">Pemasangan Alat</td>
      <td width="80%">
		 <?php 
				$array_item = ['IV Kateter'=>'1','Urin Kateter'=>'2'];
				echo extract_checkbox_val($PEMASANGAN_ALAT,$array_item);
			?>		
			</td>
    </tr>
		<tr>
      <td width="20%">Protokol Kemoterapi</td>
      <td width="80%">
		 <?php 
		
				if ($PROTOKOL_KEMOTERAPI=='1') echo 'Ada'; else echo 'Tidak'; ; 
	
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
 <div><em>dicetak ke-<?php echo $this->mrajal->asperawat_print_counter($idxpasien,$idxdaftar,$koderm); ?> oleh:<?=session()->get('idp')?> tgl. <?=datenow()?> </em></div>

      </div>
	 </td>
	</tr>
</tbody>

</table>
</body>
	</html>	