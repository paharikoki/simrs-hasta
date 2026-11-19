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
$koderm = 'RM-94e';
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
  return redirect()->to(base_url().'rawatinap/asmedis_rehab?ida='.$ida.'');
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
'SUHU',
'PERNAFASAN'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:@$rdata[''.$val.''];
endforeach;		

$NADI_NOTE = !empty($dvd['NADI_NOTE']) ? $dvd['NADI_NOTE'] :'1';
$CARA_MASUK = (!empty($dvd['CARA_MASUK']) OR @$dvd['CARA_MASUK']!='')?@$dvd['CARA_MASUK']:'';
$_arrvar_dokter = ['PENGHENTIAN_TINDAKAN','SARAN',
'PLANCARE',	
'KONDISI_NUTRISI',
'KESADARAN',
'PENUNJANG_LAB',
'PENUNJANG_RADIOLOGI',
'PENUNJANG_ECG',
'PENUNJANG_LAIN',
'MASALAH_MEDIS','STATUS_LOKALIS','KEBUTUHAN_PELAYANAN','DPJP_RANAP'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:@$rdata[''.$val.''];
endforeach;						

$MASALAH_KEPERAWATAN = !empty($dvd['MASALAH_KEPERAWATAN']) ? $dvd['MASALAH_KEPERAWATAN'] :@$rdata['MASALAH_KEPERAWATAN'];

$_arrvar_dokter = ['STATUS_SOSIAL','GAIT',
'AMBULASI',	
'ORTHOSIS',
'PROTHESA',
'KEPALA_LEHER',
'THORAX',
'ABDOMEN',
'EXTREMITAS','STATUS_MUSKULOS','RING_MOVEMENT','MUSCLE_TEST','SPASTISITAS','REFLEK_FISIOLOGIS','REFLEK_PATOLOGIS','SENSORIS','KLONUS','STATUS_LOKAL','INSPEKSI','PALPASI','SPESIAL_TEST','NERVUS_CRANIALIS'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;									
$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : date('Y-m-d');
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('H:i:s',strtotime($dvd['JAM_MULAI']))  : date('H:i:s');
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
//tindak lanjut
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');				
$id_gambar = 7;

           include APPPATH.'Views/inc.header_label.php'; ?>


 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>PENGKAJIAN MEDIS RAWAT INAP REHABILITASI MEDIK<u></strong></span> 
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
	</tr>
	  <tr>
    <td width="20%">Status Psikologi, Sosial, Spiritual, Ekonomi</td>
    <td><?php
   echo $STATUS_SOSIAL;
    ?></td>
  </tr>
</table>
<?php include (APPPATH."Views/rajal/prints/inc.print_ttv.php"); ?>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
	 <tr>
    <td width="10%">Kesadaran</td>
    <td width="40%"><?php
    $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
    echo extract_checkbox_val($KESADARAN,$array_item);
    ?></td>
		 <td width="10%">Gait</td>
    <td width="40%"><?php
   	echo $GAIT;
    ?></td>
  </tr>
	<tr>
		<td>Ambulasi</td>
			<td><?php
				echo $AMBULASI;
			?></td>
		<td>Jalan</td>
			<td><?php
			 $_arrcaramasuk = array('Jalan tanpa bantuan','Digendong','Kursi roda','Brankard'); 
       echo $CARA_MASUK;
		
		 	?></td>
	</tr>
	<tr>
		<td>Orthosis</td>
			<td><?php
			echo $ORTHOSIS;
			?></td>
			<td>Prothesa</td>
			<td><?php
			echo $PROTHESA;
			?></td>
	</tr>
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  
		<tr>
      <td colspan="4"><strong>Status Generalis</strong></td>
     
    </tr>
    <tr>
      <td width="15%">Kepala dan Leher</td>
      <td  width="35%"><?php
   echo $KEPALA_LEHER;
    ?></td>
			 <td width="15%">Thoraks</td>
      <td width="35%"><?php
   echo $THORAX;
    ?></td>
    </tr>
    <tr>
			 <td>Abdomen</td>
      <td><?php
   echo $ABDOMEN;
    ?></td>
      <td>Ekstremitas</td>
      <td><?php
   echo $EXTREMITAS;
    ?></td>
    </tr>
</table> 
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="2"><strong>Status Muskuloskeletal</strong></td>
     
    </tr>
    <tr>
      <td width="40%"><?php
   echo $STATUS_MUSKULOS;
    ?></td>
      <td><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tbody>
    <tr>
      <td width="10%">Range Of Motion</td>
      <td width="40%"><?php
   echo $RING_MOVEMENT;
    ?></td>
    </tr>
    <tr>
      <td width="10%">Manual Muscle Test</td>
      <td><?php
   echo $MUSCLE_TEST;
    ?></td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
</table>	
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Status Neurologis</strong></td>
     
    </tr>
    <tr>
      <td width="10%">N. Cranialis</td>
      <td width="40%"><?php
   echo $NERVUS_CRANIALIS;
    ?></td>
			  <td width="10%">Spastisitas</td>
      <td width="40%"><?php
   echo $SPASTISITAS;
    ?></td>
    </tr>
		<tr>
      <td>Reflek Fisiologis</td>
      <td><?php
   echo $REFLEK_FISIOLOGIS;
    ?></td>
			 <td>Reflek Patologis</td>
      <td><?php
   echo $REFLEK_PATOLOGIS;
    ?></td>
    </tr>
	
		<tr>
      <td>Sensoris</td>
      <td><?php
   echo $SENSORIS;
    ?></td>
			 <td>Klonus</td>
      <td><?php
   echo $KLONUS;
    ?></td>
    </tr>
		
		<tr>
      <td colspan="2"><strong>Status Lokal</strong></td>
     
    </tr>
		<tr>
      <td width="10%">Inspeksi</td>
      <td width="40%"><?php
   echo $INSPEKSI;
    ?></td>
			 <td width="10%">Palpasi</td>
      <td width="40%"><?php
   echo $PALPASI;
    ?></td>
    </tr>
		<tr>
      <td>Spesial Tes</td>
      <td><?php
   echo $SPESIAL_TEST;
    ?></td>
    </tr>
	
  </tbody>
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

</body>
</html>	