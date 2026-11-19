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
 <script src="<?=PLUGIN_URL?>jquery/jquery.min.js"></script>
	<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>imgnotes.min.css">

<?php 
$koderm = 'RM-43g';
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
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
  $this->mranap->update_printcounter_asesmen('t_diagnosaterapi_ranap',$idxdaftar,$koderm);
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
$diag_qry = $this->mranap->asmedis($idxpasien,$idxdaftar,$koderm);
   
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();						
if ($total_rows == 0) {
  return redirect()->to(base_url().'rawatinap/asmedis_ranap_obsgyn?ida='.$ida.'');
  exit();
}		

$kasus_bl	= (!empty($dvd['KASUS_BL']) OR $dvd['KASUS_BL']!='') ? $dvd['KASUS_BL'] : '';
$IDXTERAPI	= !empty($dvd['IDXTERAPI']) ? $dvd['IDXTERAPI'] : '';
$KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : '';
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] : '';
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : '';
$_arrvar_dokter = ['KDPOLYRUJUK',
'ALASAN_TINDAK_LANJUT',
'CATATAN_TINDAK_LANJUT'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;	
$TINDAK_LANJUT = (!empty($dvd['TINDAK_LANJUT']) OR @$dvd['TINDAK_LANJUT']!='')? @$dvd['TINDAK_LANJUT'] : '1';
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;									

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
'PERNAFASAN','STATUS_LOKALIS'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		

$_arrvar_dokter = ['PENGHENTIAN_TINDAKAN','SARAN',
'PLANCARE',	
'KONDISI_NUTRISI',
'KESADARAN',
'GCS',
'PENUNJANG_LAB',
'PENUNJANG_RADIOLOGI',
'PENUNJANG_ECG',
'PENUNJANG_LAIN',
'MASALAH_MEDIS',
'MASALAH_KEPERAWATAN','KEBUTUHAN_PELAYANAN','DPJP_RANAP','SARAN_RANAP'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;						

$_arrvar_obgyn = ['OB_HAID_DIUSIA',
'OB_SIKLUS_HAID',
'OB_HAID_TERATUR',
'OB_HPHT',
'OB_USIA_KEHAMILAN',
'OB_MENIKAH_DIUSIA',
'OB_SUAMI_KE',
'OB_KONTRASEPSI',
'OB_KONTRASEPSI_LAIN',
'OB_HAMIL_G',
'OB_HAMIL_P',
'OB_HAMIL_AB','OB_BB_SEBELUM_HAMIL'];
foreach ( $_arrvar_obgyn as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;

						
$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : date('Y-m-d');
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('H:i:s',strtotime($dvd['JAM_MULAI']))  : date('H:i:s');
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
//tindak lanjut
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');				
$khash = enc_dec(1,$idxdaftar.$CREATED_BY.$koderm.$tanggal_diag);
$khash = str_replace('+','',$khash);
$sel1=$sel2='';       
$id_gambar = 3;

           include APPPATH.'Views/inc.header_label.php'; ?>

 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>PENGKAJIAN MEDIS RAWAT INAP OBSGYN<u></strong></span> 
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
					<td width="25%">: <?=$namakamar?> / <?=$nott?></td>
					<td width="10%">Tgl MRS</td>
					<td width="20%">: <?=dateformatindo($tgl_masukrs_awal,92)?></td>
					<td width="10%">Cara Bayar</td>
					<td width="25%">: <?=$carabayar?></td>
				</tr>
			</tbody>
</table>
<table  width="100%" cellspacing="0" cellpadding="2" border="1">
		<tr>
			<td width="20%" bgcolor="#DADADA"><strong>DIISI OLEH DOKTER</strong></td>
			<td>Tanggal : <?=$tanggal_diag?> <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                  <?php
								 $qd = $this->mranap->dokter_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')==4) {
									    echo session()->get('nama');
									 } else if (trim($rd['CREATED_BY'])!='0') {
                    echo $this->simrs->get_nama_karyawan($rd['CREATED_BY']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')==4) { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Dokter Yang Menangani';
									  }
								  }
								 ?>
                            </select>
            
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
    <td width="10%" valign="top">BB Sebelum Hamil</td>
    <td valign="top"><?php
   		  echo $OB_BB_SEBELUM_HAMIL;
    ?> Kg</td>
		  <td width="10%" valign="top">Kesadaran</td>
    <td width="40%" valign="top"><?php
    $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
    echo str_replace(['#','|'],[', ',' : '], $KESADARAN);
    ?></td>
  </tr>
	 <tr>
    
		 <td width="10%" valign="top">Kondisi Nutrisi</td>
    <td width="40%" valign="top"><?php
       echo $KONDISI_NUTRISI;
    ?></td>
  </tr>

	
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tbody>
		  <tr>
      <td colspan="4"><strong>Riwayat Reproduksi Wanita</strong></td>
    </tr>
    <tr>
      <td width="15%" valign="top">Haid pertama usia</td>
      <td width="35%" valign="top"><?php
          echo $OB_HAID_DIUSIA;
          ?>
      tahun</td>
      <td width="15%" valign="top">Siklus Haid</td>
      <td width="35%" valign="top"><?php
          echo $OB_SIKLUS_HAID.' hari<br>';
				  if ($OB_HAID_TERATUR=='1') { echo 'Teratur'; } else { echo 'Tidak Teratur'; }
          ?></td>
    </tr>
    <tr>
      <td valign="top">HPHT</td>
      <td valign="top"><?php
          echo $OB_HPHT;
          ?></td>
      <td valign="top">Usia Kehamilan</td>
      <td valign="top"><?php
          echo $OB_USIA_KEHAMILAN;
          ?> minggu</td>
    </tr>
    <tr>
      <td valign="top">Menikah usia</td>
      <td valign="top"><?php
          echo $OB_MENIKAH_DIUSIA;
          ?> tahun</td>
      <td valign="top">Saat in menikah dengan suami ke</td>
      <td valign="top"><?php
          echo $OB_SUAMI_KE;
          ?></td>
    </tr>
    <tr>
      <td valign="top">Kontrasepsi</td>
      <td valign="top"><?php
          echo $OB_KONTRASEPSI;
          ?></td>
      <td valign="top">Kontrasepsi lainnya</td>
      <td valign="top"><?php
          echo $OB_KONTRASEPSI_LAIN;
          ?></td>
    </tr>
    <tr>
      <td valign="top">Hamil Saat Ini</td>
      <td valign="top"><p>G.
        <?php
          echo $OB_HAMIL_G;
          ?></p>
<p>P. 
<?php
          echo $OB_HAMIL_P;
          ?></p>
<p>Ab.
<?php
          echo $OB_HAMIL_AB;
          ?></p></td>
      <td valign="top">&nbsp;</td>
      <td valign="top">&nbsp;</td>
    </tr>
  </tbody>
</table>	
	
<table width="100%" id="tblgambar" border="1" cellpadding="2" cellspacing="0" class="font11">
<tr>
    <td colspan="2">Status Lokalis </td>
				</tr>
        <tr>
          <td width="40%"><img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>"  alt="gambar asesmen" width="400" style="margin: auto;" id="tern"></td>
          <td  width="60%" valign="top"> 
						<?php
             $qnotes =  $this->mranap->get_img_anno($idxpasien,$idxdaftar,$id_gambar);
	$jumnotes = $qnotes->getNumRows();
	$z =1;
	foreach ($qnotes->getResultArray() as $rnotes) {
    $dsp_note=trim($rnotes['note']);
	  echo $z.'. '.$dsp_note.'';
	
	 echo '<br><br>';
	 $z++;
     }
     ?><p>Pemeriksaan Fisik : <br><?=$STATUS_LOKALIS?></p></td>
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
	
<?php include (APPPATH."Views/ranap/prints/inc.print_penatalaksanaan.php"); ?>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td width="20%">Instruksi</td>
    <td width="80%"><?php
    echo $SARAN;
    ?></td>
  </tr>
</table>		


<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center" valign="top">
        Kepanjen, <?=date('d-m-Y')?><br>
         Dokter Pemeriksa,<br>
         <?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
				?>
        </td>
    </tr>
</table>
<br>
 <div class="font9"><em>dicetak ke-<?php echo $this->mranap->asmedis_print_counter($idxpasien,$idxdaftar,$koderm); ?> oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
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
					$qimg = $this->mranap->get_img_anno($idxpasien,$idxdaftar,$id_gambar);
					if ($qimg->getNumRows() > 0 ) :
					foreach ($qimg->getResultArray() as $rimg) {
			
	  				$dsp_note=trim($rimg['note']);
				?>
                    var myAnnotation = {
                        src: '<?=$this->simrs->dsp_diag_img($id_gambar)?>',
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