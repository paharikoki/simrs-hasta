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
   <title><?=METATITLE?> Pengkajian Medis Rajal</title>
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
$koderm = 'RM RJ 1';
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
      $nama_kamar =  $rpx[0]['namaklinik'];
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
 
  $this->mrajal->update_printcounter_asesmen('t_diagnosadanterapi',$idxdaftar,$koderm);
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
$diag_qry = $this->mrajal->asmedis($idxpasien,$idxdaftar,$koderm);
   
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();						
						

$sql1 = $this->mrajal->asperawat_for_sharing_data($idxpasien,$idxdaftar);
foreach ($sql1->getResultArray() as $rdata);						
						
$kasus_bl	= !empty($dvd['KASUS_BL']) ? $dvd['KASUS_BL'] : '';
$IDXTERAPI	= !empty($dvd['IDXTERAPI']) ? $dvd['IDXTERAPI'] : '';
$auto_anamnesis	= !empty($dvd['AUTO_ANAMNESIS']) ? $dvd['AUTO_ANAMNESIS'] : '';
$hetero_anamnesis	= !empty($dvd['HETERO_ANAMNESIS']) ? $dvd['HETERO_ANAMNESIS'] : '';
$HETERO_ANAMNESIS_DARI	= !empty($dvd['HETERO_ANAMNESIS_DARI']) ? $dvd['HETERO_ANAMNESIS_DARI'] : '';
$HETERO_ANAMNESIS_HUBUNGAN	= !empty($dvd['HETERO_ANAMNESIS_HUBUNGAN']) ? $dvd['HETERO_ANAMNESIS_HUBUNGAN'] : '';
$KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : @$rdata['ANAMNESIS'];
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] : '';
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : '';
$CLINICAL_IMPRESSION = !empty($dvd['CLINICAL_IMPRESSION']) ? $dvd['CLINICAL_IMPRESSION'] : '';	
$SARAN_DIET = !empty($dvd['SARAN_DIET']) ? $dvd['SARAN_DIET'] : '';									

$icd_code1 = !empty($dvd['ICD_10DOK']) ? $dvd['ICD_10DOK'] : '';
$diagnosa_medis1 = !empty($dvd['DIAGNOSA_MEDIS']) ? $dvd['DIAGNOSA_MEDIS'] : '';
for ($a=2;$a<=10;$a++) {
 ${"icd_code".$a}= !empty($dvd['ICD_10DOK'.$a.'']) ? $dvd['ICD_10DOK'.$a.''] : '';
 ${"diagnosa_medis".$a}= !empty($dvd['DIAGNOSA_MEDIS'.$a.'']) ? $dvd['DIAGNOSA_MEDIS'.$a.''] : '';
}

$icdcm_code1 = !empty($dvd['ICD_9DOK']) ? $dvd['ICD_9DOK'] : '';
$nama_icd91 = !empty($dvd['NAMA_ICD9']) ? $dvd['NAMA_ICD9'] : '';
for ($j=2;$j<=10;$j++) :
${"icdcm_code".$j} = !empty($dvd['ICD_9DOK'.$j.'']) ? $dvd['ICD_9DOK'.$j.''] : '';
${"nama_icd9".$j} = !empty($dvd['NAMA_ICD9'.$j.'']) ? $dvd['NAMA_ICD9'.$j.''] : '';
endfor;

$ID_DETAIL	= !empty($dvd['ID']) ? $dvd['ID'] : '';


$_arrvar_dokter = ['RIWAYAT_ALERGI','GCS',
'TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE',
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'NADI_NOTE',									 
'SUHU',
'PERNAFASAN','OBYEKTIF_LAIN'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:@$rdata[''.$val.''];
endforeach;		

$_arrvar_dokter = ['PENGHENTIAN_TINDAKAN','SARAN',
'PLANCARE',	
'KONDISI_NUTRISI',
'KESADARAN',
'PENUNJANG_LAB',
'PENUNJANG_RADIOLOGI',
'PENUNJANG_ECG',
'PENUNJANG_LAIN',
'MASALAH_MEDIS','STATUS_LOKALIS','KEBUTUHAN_PELAYANAN'];		
foreach ( $_arrvar_dokter as $val) :  
	${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;						

if (@$rdata['id_diagnosis']!='') {						
$id_diagnosis = "'".str_replace("#","','",@$rdata['id_diagnosis'])."'";	
	
$sql_askep	= $this->db->query("select GROUP_CONCAT(NAMA_DIAGNOSIS SEPARATOR ', ') as nama_diagnosis from askep_diagnosis where KODE IN (".$id_diagnosis.")");	
$raskep = 	$sql_askep->getResultArray();
	$askep_diagnosis = @$raskep[0]['nama_diagnosis']; 
} else {
	$askep_diagnosis = '';
}
$MASALAH_KEPERAWATAN = !empty($dvd['MASALAH_KEPERAWATAN']) ? $dvd['MASALAH_KEPERAWATAN'] : $askep_diagnosis;

$_arrvar_dokter = ['KDPOLYRUJUK','TINDAK_LANJUT',
'ALASAN_TINDAK_LANJUT',
'CATATAN_TINDAK_LANJUT','KEBUTUHAN_PELAYANAN','DPJP_RANAP','KDDOKTER_RUJUK_KLINIK'];
foreach ( $_arrvar_dokter as $val) :  
	${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;
						
$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : date('Y-m-d');
$POLY_KONTROL =(@$dvd['POLY_KONTROL']!='' && !empty($dvd['POLY_KONTROL'])) ? $dvd['POLY_KONTROL'] : '';
$TGL_KONTROL =(@$dvd['TGL_KONTROL']!='' && !empty($dvd['TGL_KONTROL'])) ? date('d-m-Y',strtotime($dvd['TGL_KONTROL'])) : '';
$created_by = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY']: '';	
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('H:i:s',strtotime($dvd['JAM_MULAI']))  : '';
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');

 $jam_mulai1 = ($jam_mulai!='')?$jam_mulai : curtime();
$tanggal_diag1 = date('Ymd',strtotime($tanggal_diag)).date('Hi',strtotime($jam_mulai1));		
 $khash = enc_dec(1,$idxdaftar.$CREATED_BY.$koderm.$tanggal_diag1);
 $khash = str_replace('+','',$khash);

$qobat = $this->mrajal->terapi_obat1($idxpasien,$idxdaftar,$khash);
$qobat1 = $this->mrajal->terapi_obat_racikan1($idxpasien,$idxdaftar,$khash);
$total_obat = $qobat->getNumRows();
$total_obat1 = $qobat1->getNumRows();

$sel1=$sel2='';
    
       
        
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         <?=$koderm?>  &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>PENGKAJIAN MEDIS RAWAT JALAN <u></strong></span> 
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
<table  width="100%" cellspacing="0" cellpadding="2" border="1">
		<tr>
			<td width="20%" bgcolor="#DADADA"><strong>DIISI OLEH DOKTER</strong></td>
			<td>Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                  <?php
								 $qd = $this->mrajal->dokter_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')=='4') {
									    echo session()->get('nama');
									 } else if (trim($rd['CREATED_BY'])!='0') {
                    echo $this->simrs->get_nama_karyawan($rd['CREATED_BY']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='4') { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Dokter Yang Menangani';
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
		<td><?php if ($kasus_bl==1) echo 'Baru'; else echo 'Lama'; ?></td>
  </tr>
  <?php include (APPPATH."Views/rajal/prints/inc.print_sumber_anamnesis.php"); ?>
	<tr>
    <td width="20%">Keluhan Utama</td>
    <td width="80%"><?php
    echo $KELUHAN_UTAMA;
    ?></td>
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
    <td width="20%">Riwayat Alergi</td>
    <td><?php
   		echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$RIWAYAT_ALERGI);
    ?></td>
  </tr>
	
</table>
<?php include (APPPATH."Views/rajal/prints/inc.print_ttv.php"); ?>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
	 <tr>
    <td width="10%">Kesadaran</td>
    <td width="40%"><?php
    $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
    echo str_replace(['#','|'],[', ',' : '], $KESADARAN);
    ?></td>
		 <td width="10%">Kondisi Nutrisi</td>
    <td width="40%"><?php
       echo $KONDISI_NUTRISI;
    ?></td>
  </tr>
</table>
	
<table width="100%" id="tblgambar" border="1" cellpadding="2" cellspacing="0" class="font11">
<tr>
    <td colspan="2">Status Lokalis</td>
				</tr>
        <tr>
          <td width="40%"><img src="<?=$this->simrs->dsp_diag_img(1)?>"  alt="gambar asesmen" width="400" style="margin: auto;" id="tern"></td>
          <td  width="60%" valign="top"> 
						
						<?php
             $qnotes = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);
	$jumnotes = $qnotes->getNumRows();
	$z =1;
	foreach ($qnotes->getResultArray() as $rnotes) {
    $dsp_note=trim($rnotes['note']);
	  echo $z.'. '.$dsp_note.'';
	
	 echo '<br><br>';
	 $z++;
     }
     ?> <p>Pemeriksaan Fisik : <br><?=$STATUS_LOKALIS?></p></td>
	</tr>
</table>

<?php include (APPPATH."Views/rajal/prints/inc.print_hasil_penunjang.php"); ?>
<?php include (APPPATH."Views/rajal/prints/inc.print_diagnosa_new.php"); ?>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td width="20%">Permasalahan Medis</td>
    <td width="80%"><?php
    echo $MASALAH_MEDIS;
    ?></td>
  </tr>
  <tr>
    <td width="20%">Permasalahan Keperawatan</td>
    <td width="80%"><?php
    echo $MASALAH_KEPERAWATAN;
    ?></td>
  </tr>
</table>
	
<?php include (APPPATH."Views/rajal/prints/inc.print_penatalaksanaan_new.php"); ?>
<?php //include (APPPATH."Views/rajal/prints/inc.print_konsul.php"); ?>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td width="20%">Saran / Anjuran / Instruksi</td>
    <td width="80%"><?php
    echo $SARAN;
    ?></td>
  </tr>
</table>		

<?php include (APPPATH."Views/rajal/prints/inc.print_tindak_lanjut.php"); ?>                
<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Dokter,<br>
       

         <?php
            if ($CREATED_BY!='') :
         		echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
			?>
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak ke-<?php echo $this->mrajal->asmedis_print_counter($idxpasien,$idxdaftar,$koderm); ?> oleh:<?=session()->get('nama');?> tgl. <?=datenow()?> </em></div>
	  </div>
	 </td>
	</tr>
</tbody>



</table>

<script src="<?=JS_URL?>annotorious.min.js"></script>
<script> 
 function setAnnotations() {
				anno.makeAnnotatable(document.getElementById('tern'));
				
				<?php
					$i = 1;
					$qimg = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);
					if ($qimg->getNumRows() > 0 ) :
					foreach ($qimg->getResultArray() as $rimg) {
			
	  				$dsp_note=trim($rimg['note']);
				?>
                    var myAnnotation = {
                        src: '<?=$this->simrs->dsp_diag_img(1)?>',
                        text: '<?=$dsp_note?>',
												id : '<?=$rimg['ID']?>',
                        shapes: [{
                            type: 'rect',
                            geometry: { x: <?=$rimg['x1']?>, y: <?=$rimg['y1']?>, width: <?=$rimg['width']?>, height: <?=$rimg['height']?> }
                        }],
                        editable: true
                    };
					
                   anno.addAnnotation(myAnnotation);
				   
				<?php $i++;  } endif; ?>
            }
$(document).ready(function(){

setAnnotations();
anno.addHandler('onAnnotationCreated', function(annotation) {
    saveAnnotations(annotation.text,annotation.shapes[0].geometry);
});

anno.addHandler('onAnnotationUpdated', function(annotation) {
  updateAnnotations(annotation.id,annotation.text,annotation.shapes[0].geometry);
});

anno.addHandler('onAnnotationRemoved', function(annotation) {
  deleteAnnotations(annotation.id);
});

})			
</script>
</body>
</html>	