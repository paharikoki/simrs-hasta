<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mpenunjang = new Mpenunjang();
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
$koderm = 'RM-77b';		
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
  return redirect()->to(base_url('giziranap'));
  exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
      return redirect()->to(base_url('giziranap'));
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
      return redirect()->to(base_url('giziranap'));
      exit();
  }
}  
			
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_asuhan_gizi set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."' and KODE_RM='".$koderm."' and STATUSID='1'"); 
	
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
$diag_qry = $this->mpenunjang->qasuhan_gizi($idx,'4');
   
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();						

$ID	= !empty($dvd['ID']) ? $dvd['ID'] : '';
$kasus_bl	= !empty($dvd['KASUS_BL']) ? $dvd['KASUS_BL'] : '';
$KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : '';
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] : '';
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : '';
$RIWAYAT_ALERGI = !empty($dvd['RIWAYAT_ALERGI']) ? $dvd['RIWAYAT_ALERGI'] : '0';						
$KDDOKTER = !empty($dvd['KDDOKTER']) ? $dvd['KDDOKTER'] : '';	

$_arrvar_gizi=['DIAGNOSA',
'BB',
'TB',
'IMT',
'BBI',
'LLA',
'BBU',
'TBU',
'BB_TB',
'STATUS_GIZI',
'TINGGI_LUTUT',
'LABORATORIUM',
'TENSI',
'TENSI_DIASTOLE',
'SUHU',
'NADI',
'PERNAFASAN',
'MASALAH_SALURAN_CERNA',
'POLA_MAKAN',
'KONSUMSI_HEWANI',
'KONSUMSI_NABATI',
'KONSUMSI_SAYUR',
'KONSUMSI_BUAH',
'KONSUMSI_MAKANAN_POKOK',
'KONSUMSI_CAMILAN',
'CARA_PEMASAKAN',
'FOOD_SUPLEMEN',
'FOOD_ADDITIVE',
'ALERGI',
'KEBIASAAN_OLAHRAGA',
'LAIN_LAIN',
'SOSIAL_EKONOMI',
'DIAGNOSIS_GIZI',
'TUJUAN_DIET',
'PRINSIP_DIET',
'RENCANA_TERAPI',
'MATERI_KONSULTASI'];
 foreach ( $_arrvar_gizi as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
		 endforeach;
$DIAG_INTAKE_1 = (!empty($dvd['DIAG_INTAKE_1']) OR @$dvd['DIAG_INTAKE_1']!='') ? $dvd['DIAG_INTAKE_1'] : ''; 
$DIAG_INTAKE_2 = (!empty($dvd['DIAG_INTAKE_2']) OR @$dvd['DIAG_INTAKE_2']!='') ? $dvd['DIAG_INTAKE_2'] : '';
$DIAG_INTAKE_3 = (!empty($dvd['DIAG_INTAKE_3']) OR @$dvd['DIAG_INTAKE_3']!='') ? $dvd['DIAG_INTAKE_3'] : '';
$DIAG_KLINIK_1 = (!empty($dvd['DIAG_KLINIK_1']) OR @$dvd['DIAG_KLINIK_1']!='') ? $dvd['DIAG_KLINIK_1'] : '';
$DIAG_KLINIK_2 = (!empty($dvd['DIAG_KLINIK_2']) OR @$dvd['DIAG_KLINIK_2']!='') ? $dvd['DIAG_KLINIK_2'] : '';
$DIAG_KLINIK_3 = (!empty($dvd['DIAG_KLINIK_3']) OR @$dvd['DIAG_KLINIK_3']!='') ? $dvd['DIAG_KLINIK_3'] : '';
$DIAG_BEHAVIOUR_1 = (!empty($dvd['DIAG_BEHAVIOUR_1']) OR @$dvd['DIAG_BEHAVIOUR_1']!='') ? $dvd['DIAG_BEHAVIOUR_1'] : '';
$DIAG_BEHAVIOUR_2 = (!empty($dvd['DIAG_BEHAVIOUR_2']) OR @$dvd['DIAG_BEHAVIOUR_2']!='') ? $dvd['DIAG_BEHAVIOUR_2'] : '';
$DIAG_BEHAVIOUR_3 = (!empty($dvd['DIAG_BEHAVIOUR_3']) OR @$dvd['DIAG_BEHAVIOUR_3']!='') ? $dvd['DIAG_BEHAVIOUR_3'] : '';
$SOSIAL_EKONOMI_1 = (!empty($dvd['SOSIAL_EKONOMI_1']) OR @$dvd['SOSIAL_EKONOMI_1']!='') ? $dvd['SOSIAL_EKONOMI_1'] : '';
$SOSIAL_EKONOMI_2 = (!empty($dvd['SOSIAL_EKONOMI_2']) OR @$dvd['SOSIAL_EKONOMI_2']!='') ? $dvd['SOSIAL_EKONOMI_2'] : '';
$RENCANA_TINDAK_LANJUT = (!empty($dvd['RENCANA_TINDAK_LANJUT']) OR @$dvd['RENCANA_TINDAK_LANJUT']!='') ? $dvd['RENCANA_TINDAK_LANJUT'] : '';
$MONEV_1 = (!empty($dvd['MONEV_1']) OR @$dvd['MONEV_1']!='') ? $dvd['MONEV_1'] : '';
$_monev1 = explode("#",$MONEV_1);
$MONEV_2 = (!empty($dvd['MONEV_2']) OR @$dvd['MONEV_2']!='') ? $dvd['MONEV_2'] : '';
$_monev2 = explode("#",$MONEV_2);
$MONEV_3 = (!empty($dvd['MONEV_3']) OR @$dvd['MONEV_3']!='') ? $dvd['MONEV_3'] : '';
$_monev3 = explode("#",$MONEV_3);
$MONEV_4 = (!empty($dvd['MONEV_4']) OR @$dvd['MONEV_4']!='') ? $dvd['MONEV_4'] : '';
$_monev4 = explode("#",$MONEV_4);
$MONEV_5 = (!empty($dvd['MONEV_5']) OR @$dvd['MONEV_5']!='') ? $dvd['MONEV_5'] : '';
$_monev5 = explode("#",$MONEV_5);
$MONEV_6 = (!empty($dvd['MONEV_6']) OR @$dvd['MONEV_6']!='') ? $dvd['MONEV_6'] : '';
$_monev6 = explode("#",$MONEV_6);
$MONEV_LAIN = (!empty($dvd['MONEV_LAIN']) OR @$dvd['MONEV_LAIN']!='') ? $dvd['MONEV_LAIN'] : '';
$MONEV_LAIN_1 = (!empty($dvd['MONEV_LAIN_1']) OR @$dvd['MONEV_LAIN_1']!='') ? $dvd['MONEV_LAIN_1'] : '';
$_monevlain1 = explode("#",$MONEV_LAIN_1);

$ALERGI_MAKANAN = (!empty($dvd['ALERGI_MAKANAN']) OR @$dvd['ALERGI_MAKANAN']!='') ? $dvd['ALERGI_MAKANAN'] : '';
$PERKRIPSI_DIET = (!empty($dvd['PERKRIPSI_DIET']) OR @$dvd['PERKRIPSI_DIET']!='') ? $dvd['PERKRIPSI_DIET'] : '';
$RESIKO_MALNUTRISI = (!empty($dvd['RESIKO_MALNUTRISI']) OR @$dvd['RESIKO_MALNUTRISI']!='') ? $dvd['RESIKO_MALNUTRISI'] : '';
$KONDISI_UMUM = (!empty($dvd['KONDISI_UMUM']) OR @$dvd['KONDISI_UMUM']!='') ? $dvd['KONDISI_UMUM'] : '';


$PRINSIP_DIET_1 = (!empty($dvd['PRINSIP_DIET_1']) OR @$dvd['PRINSIP_DIET_1']!='') ? $dvd['PRINSIP_DIET_1'] : '';
$PRINSIP_DIET_2 = (!empty($dvd['PRINSIP_DIET_2']) OR @$dvd['PRINSIP_DIET_2']!='') ? $dvd['PRINSIP_DIET_2'] : '';
$PRINSIP_DIET_3 = (!empty($dvd['PRINSIP_DIET_3']) OR @$dvd['PRINSIP_DIET_3']!='') ? $dvd['PRINSIP_DIET_3'] : '';
$PRINSIP_DIET_4 = (!empty($dvd['PRINSIP_DIET_4']) OR @$dvd['PRINSIP_DIET_4']!='') ? $dvd['PRINSIP_DIET_4'] : '';
$PRINSIP_DIET_5 = (!empty($dvd['PRINSIP_DIET_5']) OR @$dvd['PRINSIP_DIET_5']!='') ? $dvd['PRINSIP_DIET_5'] : '';
$PRINSIP_DIET_6 = (!empty($dvd['PRINSIP_DIET_6']) OR @$dvd['PRINSIP_DIET_6']!='') ? $dvd['PRINSIP_DIET_6'] : '';
$PRINSIP_DIET_7 = (!empty($dvd['PRINSIP_DIET_7']) OR @$dvd['PRINSIP_DIET_7']!='') ? $dvd['PRINSIP_DIET_7'] : '';
$TERAPI_DIET_1 = (!empty($dvd['TERAPI_DIET_1']) OR @$dvd['TERAPI_DIET_1']!='') ? $dvd['TERAPI_DIET_1'] : '';
$TERAPI_DIET_2 = (!empty($dvd['TERAPI_DIET_2']) OR @$dvd['TERAPI_DIET_2']!='') ? $dvd['TERAPI_DIET_2'] : '';
$_terapi_diet2 = explode("#",$TERAPI_DIET_2);
$TERAPI_DIET_3 = (!empty($dvd['TERAPI_DIET_3']) OR @$dvd['TERAPI_DIET_3']!='') ? $dvd['TERAPI_DIET_3'] : '';
$_terapi_diet3 = explode("#",$TERAPI_DIET_3);
$TERAPI_DIET_4 = (!empty($dvd['TERAPI_DIET_4']) OR @$dvd['TERAPI_DIET_4']!='') ? $dvd['TERAPI_DIET_4'] : '';
$_terapi_diet4 = explode("#",$TERAPI_DIET_4);
$TERAPI_DIET_5 = (!empty($dvd['TERAPI_DIET_5']) OR @$dvd['TERAPI_DIET_5']!='') ? $dvd['TERAPI_DIET_5'] : '';
$TERAPI_DIET_6 = (!empty($dvd['TERAPI_DIET_6']) OR @$dvd['TERAPI_DIET_6']!='') ? $dvd['TERAPI_DIET_6'] : '';
$TERAPI_DIET_7 = (!empty($dvd['TERAPI_DIET_7']) OR @$dvd['TERAPI_DIET_7']!='') ? $dvd['TERAPI_DIET_7'] : '';
$PERUBAHAN_DIET = (!empty($dvd['PERUBAHAN_DIET']) OR @$dvd['PERUBAHAN_DIET']!='') ? $dvd['PERUBAHAN_DIET'] : '';


$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : curdate();
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('Y-m-d H:i:s',strtotime($dvd['JAM_MULAI']))  : datenow();
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
//tindak lanjut
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');				
$sel1=$sel2='';
        
           include APPPATH.'Views/inc.header_label.php'; ?>

 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>ASUHAN GIZI PASIEN RAWAT INAP</strong></span> 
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
    <td width="10%">Kamar / Nott </td>
    <td width="25%">: <?=$namakamar?> / <?=$nott?></td>
    <td width="10%">Tgl MRS</td>
    <td width="20%">: <?=dateformatindo($tgl_masukrs,92)?></td>
    <td width="10%">Cara Bayar</td>
    <td width="25%">: 
      <?php 
        echo $carabayar;
      ?>
    </td>
  </tr>
</tbody>
</table>
<table  width="100%" cellspacing="0" cellpadding="2" border="1">
		<tr>
			<td width="20%" bgcolor="#DADADA"><strong>DIISI OLEH AHLI GIZI</strong></td>
			<td>Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                  <?php
								 $qd = $this->mpenunjang->ahligizi_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')=='9') {
									    echo session()->get('nama');
									 } else if (trim($rd['CREATED_BY'])!='0') {
											
									
									  echo $this->simrs->get_nama_karyawan($rd['CREATED_BY']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='9') { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Ahli Gizi Yang Menangani';
									  }
								  }
								 ?>
                            </select>
            
			</td>
		</tr>	 
</table>	 

<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
   <tr>
      <td colspan="4">Skrining Lanjutan</td>
     
    </tr>
		<tr>
      <td colspan="4">Diagnosis Medis</td>
     
    </tr>
    <tr>
      <td width="20%">Risiko Malnutrisi berdasarkan hasil skrining gizi oleh perawat, kondisi pasien termasuk kategori</td>
      <td><?php 
        $array_item=['Risiko Ringan (Nilai MST 0-1)'=>'1','Risiko Ringan (Nilai MST >= 2-3)'=>'2','Risiko Ringan (Nilai MST 4-5)'=>'3']; 
        echo extract_radio_single_1($RESIKO_MALNUTRISI,$array_item); ?></td>
		</tr>
		   <tr>
      <td width="20%">Pasien mempunyai diagnosis khusus</td>
      <td><?=yesno($DIAGNOSA)?></td>
		</tr>
		   <tr>
      <td width="20%">Alergi Makanan</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo str_replace(['0','1|'],['Tidak','Ya : '],$ALERGI_MAKANAN);
        ?></td>
		</tr>
		   <tr>
      <td width="20%">Perkripsi Diet</td>
      <td><?php 
        $array_item=['Makanan biasa'=>'1','Diet Khusus'=>'2']; 
        echo extract_radio_single_1($PERKRIPSI_DIET,$array_item);
         ?></td>
		</tr>
    
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td align="center" bgcolor="#DADADA"><strong>Antropometri</strong></td>
    </tr>
    <tr>
      <td>
			<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td width="15%">BB saat ini</td>
      <td width="35%"><?=$BB?> Kg</td>
      <td width="15%">BB/U</td>
      <td width="35%"><?=$BBU?> Kg</td>
    </tr>
    <tr>
      <td width="15%">BBI</td>
      <td width="35%"><?=$BBI?> Kg</td>
      <td width="15%">TB/U</td>
      <td width="35%"><?=$TBU?> cm</td>
    </tr>
    <tr>
      <td width="15%">TB</td>
      <td width="35%"><?=$TB?> cm</td>
      <td width="15%">BB/TB</td>
      <td width="35%"><?=$BB_TB?></td>
    </tr>
    <tr>
      <td width="15%">IMT</td>
      <td width="35%"><?=$IMT?> Kg/m<sup>2</sup></td>
      <td width="15%">Tinggi Lutut</td>
      <td width="35%"><?=$TINGGI_LUTUT?></td>
    </tr>
    <tr>
      <td width="15%">LLA</td>
      <td width="35%"><?=$LLA?></td>
      <td width="15%">Status Gizi</td>
      <td width="35%"><?=$STATUS_GIZI?></td>
    </tr>
  </tbody>
</table>
			</td>
    </tr>
    <tr>
      <td align="center" bgcolor="#DADADA"><strong>Biokimia / Laboratorium</strong></td>
    </tr>
    <tr>
      <td align="center"><?=$LABORATORIUM?></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td colspan="2" align="center" bgcolor="#DADADA"><strong>Klinis ( Riwayat Penyakit dan Fisik Klinis )</strong></td>
    </tr>
    <tr>
      <td width="15%">Keluhan</td>
      <td><?=$KELUHAN_UTAMA?></td>
    </tr>
    <tr>
      <td width="15%">Riwayat Penyakit</td>
      <td><?=$RIWAYAT_PENYAKIT?></td>
    </tr>
    <tr>
      <td width="15%">Kondisi Umum</td>
      <td><?=$KONDISI_UMUM?></td>
    </tr>
    <tr>
      <td colspan="2">
        <table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
    <td width="15%">Nadi</td>
    <td><?=$NADI?> x/menit</td>
    <td>Tensi</td>
      <td width="35%"><?php
			
          echo 'Sistole : '.$TENSI.' mmHg <br>';
					echo 'Diastole : '.$TENSI_DIASTOLE.' mmHg <br>';	
          ?></td>
    <tr>
     <td width="15%">Suhu</td>
      <td width="35%"><?=$SUHU?> <sup>o</sup>C</td>
    
     <td width="15%">Pernafasan</td>
      <td><?=$PERNAFASAN?> x/menit</td>
    </tr>         
   
   
  </tbody>
</table>
</td>
    </tr>
    <tr>
      <td width="15%">Masalah Saluran Cerna</td>
      <td><?php 
		$array_item = ['Mual/Muntah'=>'1','Diare/ Sembelit'=>'2','Sulit mengunyah'=>'3','Sulit menelan'=>'4','Penurunan nafsu makan'=>'4'];
	echo extract_checkbox_val($MASALAH_SALURAN_CERNA,$array_item);
			
			?>	</td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td colspan="2" align="center" bgcolor="#DADADA"><strong>Riwayat Gizi</strong></td>
    </tr>
    <tr>
      <td width="15%">Pola makan sehari</td>
      <td><?=$POLA_MAKAN?></td>
    </tr>
    <tr>
      <td width="15%">Konsumsi</td>
      <td><table width="100%" class="table">
  <tbody>
    <tr>
      <td width="15%">Lauk Hewani</td>
      <td width="35%"><?php 
				
				echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_HEWANI);
				 ?></td>
      <td width="15%">Lauk Nabati</td>
      <td width="35%"><?php 
				echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_NABATI);
					 ?></td>
			
    </tr>
    <tr>
      <td>Sayur</td>
      <td><?php 
				echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_SAYUR);
			 ?></td>
      <td>Buah</td>
      <td><?php 
					echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_BUAH);
			 ?></td>
    </tr>
		 <tr>
      <td>Makanan Pokok</td>
      <td><?php 
				echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_MAKANAN_POKOK);
				 ?></td>
      <td>Camilan</td>
      <td><?=$KONSUMSI_CAMILAN?></td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
   
    <tr>
      <td>Cara pemasakan</td>
      <td><?php   $array_item = ['Tumis'=>'1','Goreng'=>'2','Santan'=>'3','Kukus'=>'4','Sayur bening/asam'=>'4']; echo extract_checkbox_val($CARA_PEMASAKAN,$array_item); ?></td>
    </tr>
    <tr>
      <td>Food suplemen</td>
      <td><?=$FOOD_SUPLEMEN?></td>
    </tr>
    <tr>
      <td>Food additive</td>
      <td><?php $array_item = ['Penyedap rasa'=>'1','Pewarna Makanan'=>'2','Pemanis Buatan'=>'3']; 
      echo extract_checkbox_val($FOOD_ADDITIVE,$array_item);?></td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td><?php 
     
   		echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$RIWAYAT_ALERGI);
    ?> </td>
    </tr>
    <tr>
      <td>Kebiasaan olah raga</td>
      <td><?=$KEBIASAAN_OLAHRAGA?></td>
    </tr>
    <tr>
      <td>Keterangan lain-lain</td>
      <td><?=$LAIN_LAIN?></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td colspan="2" align="center" bgcolor="#DADADA"><strong>Sosial Ekonomi</strong></td>
    </tr>
    <tr>
      <td width="15%">Tinggal Bersama</td>
      <td><?php 	
      $array_item = ['Anak'=>'1','Orang Tua'=>'2','Sendiri'=>'3','Suami/Istri'=>'4','Saudara'=>'5'];
      echo extract_radio_single_1($SOSIAL_EKONOMI_1, $array_item); ?></td>
    </tr>
    <tr>
      <td width="15%">Pekerjaan</td>
      <td><?php 	
      $array_item= ['Petani'=>'1','PNS/ASN'=>'2','TNI/POLRI'=>'3','Pegawai Swasta'=>'4','Wiraswasta'=>'5','Buruh'=>'6','Pensiunan'=>'7','Tidak/Belum Bekerja'=>'8']; 
      echo extract_checkbox_val($SOSIAL_EKONOMI_2,$array_item); ?> </td>
    </tr>
  </tbody>
</table>

<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tr>
		<td colspan="3" align="center" bgcolor="#DADADA"><strong>Diagnosis Gizi</strong></td>
		
	</tr>
	 <tr>
		<td class="text-center text-bold" width="33%">Problem</td>
		<td class="text-center text-bold" width="33%"> Etiologi</td>
		<td class="text-center text-bold">Sign &amp; Symptoms</td>
	</tr>
	<tr>
		<td colspan="3" class="text-center text-bold">Domain Intake</td>
		
	</tr>
	 <tr>
		<td width="33%"><?php
        $array_item = ['Peningkatan kebutuhan energi'=>'1','Asupan makanan dan minuman peroral tidak adekuat'=>'2','Keterbatasan penerimaan makanan'=>'3',
        'Peningkatan kebutuhan protein'=>'4','Peningkatan kebutuhan serat'=>'5','Asupan energi - protein tidak adekuat'=>'6','Penurunan kebutuhan karbohidrat'=>'7',
        'Penurunan kebutuhan protein'=>'8','Penurunan kebutuhan lemak'=>'9','Penurunan kebutuhan kolesterol'=>'10','Penurunan kebutuhan serat'=>'11',
        'Penurunan kebutuhan natrium'=>'12','Penurunan kebutuhan kalium'=>'13','Penurunan kebutuhan purin'=>'14','Penurunan kebutuhan cairan'=>'15'];
        echo extract_checkbox_val($DIAG_INTAKE_1,$array_item);
    
        ?></td>
		<td width="33%"><?php
        $array_item = ['Katabolisme energi'=>'1','Anabolisme energi (Pertumbuhan)'=>'2','Faktor fisiologis'=>'3',
        'Faktor patologis'=>'4','Peningkatan kebutuhan zat gizi'=>'5','Gangguan metabolisme karbohidrat'=>'6',
        'Perubahan metabolisme lemak'=>'7','Perubahan metabolisme purin'=>'8','Perubahan metabolisme '=>'9',
        'Gangguan keseimbangan elektrolit'=>'10','Disfungsi organ liver'=>'11','Disfungsi organ renal/ginjal'=>'12',
        'Disfungsi organ jantung'=>'13','Disfungsi organ empedu'=>'14'];
        echo extract_checkbox_val($DIAG_INTAKE_2,$array_item);
        
        ?></td>
		<td><?php
        $array_item = ['Kondisi fisik klinis yang berhubungan dengan diagnosa '=>'1','Penurunan BB yang tidak diharapkan'=>'2','Hasil lab abnormal'=>'3',
        'Intake energi tidak cukup dibandingkan dengan kebutuhan'=>'4','Status gizi abnormal'=>'5'];
        echo extract_checkbox_val($DIAG_INTAKE_3,$array_item);
     
        ?></td>
	</tr>
	<tr>
		<td colspan="3" class="text-center text-bold">Domain Klinik</td>
		
	</tr>
	
	 <tr>
		<td width="33%"><?php
        $array_item = ['Kesulitan menelan '=>'1','Kesulitan mengunyah'=>'2'];
        echo extract_checkbox_val($DIAG_KLINIK_1,$array_item);
       
        ?></td>
		<td width="33%"><?php
        $array_item = ['Penyebab mekanis'=>'1','Penyebab gerakan'=>'2'];
        echo extract_checkbox_val($DIAG_KLINIK_2,$array_item);
      
        ?></td>
		<td><?php
        $array_item = ['Intake makanan menurun '=>'1','Keadaan berhubungan diagnosis'=>'2'];
        echo extract_checkbox_val($DIAG_KLINIK_3,$array_item);
      
        ?></td>
	</tr>
	<tr>
		<td colspan="3" class="text-center text-bold">Domain Behaviour</td>
		
	</tr>
	
	 <tr>
		<td width="33%"><?php
        $array_item = ['Kurangnya pengetahuan tentang gizi dan makanan'=>'1','Kepercayaan yang tidak sesuai dengan kaidah gizi'=>'2','Tidak siap terhadap perubahan diet atau gaya hidup'=>'3',
        'Kurangnya Aktivitas fisik '=>'4'];
        echo extract_checkbox_val($DIAG_BEHAVIOUR_1,$array_item);
      
        ?></td>
		<td width="33%"><?php
        $array_item = ['Pasien belum mendapat edukasi gizi terkait diet'=>'1','Paparan informasi yang salah dari lingkungan'=>'2','Kurangnya dukungan sosial (keluarga)'=>'3',
        'Belum mematuhi rekomendasi diet yang diberikan'=>'4'];
        echo extract_checkbox_val($DIAG_BEHAVIOUR_2,$array_item);
       
        ?></td>
		<td><?php
        $array_item = ['Pasien belum pernah mendapat edukasi'=>'1','Pasien belum pernah mendapat edukasi'=>'2','Masih mengkonsumsi makanan dan minuman manis pada pasien DM'=>'3','Ketidakmampuan untuk memahami perubahan yang dilakukan, penolakan terhadap perubahan yang dilakukan'=>'4'];
        echo extract_checkbox_val($DIAG_BEHAVIOUR_3,$array_item);
        ?></td>
	</tr>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">

    <tr>
      <td colspan="2" align="center" align="center" bgcolor="#DADADA"><strong>Rencana Intervensi</strong></td>
    </tr>
    <tr>
      <td width="15%">Tujuan Diet</td>
      <td><?php
      $array_item = ['Memberikan asupan makanan yang adekuat sesuai kondisi dan kemampuan pasien untuk mendukung proses penyembuhan'=>'1',
      'Meningkatkan intake makan pasien per oral untuk memenuhi kebutuhan nutrisi harian'=>'2'];
      echo extract_checkbox_val($TUJUAN_DIET,$array_item);
      ?></td>
    </tr>
    <tr>
      <td>Prinsip Diet</td>
      <td>
      <table width="100%" cellspacing="0" cellpadding="2" border="1">
          <tr>  
            <td width="15%">Diet</td>
            <td width="35%"><?=$PRINSIP_DIET_1?></td>
            <td width="15%">Karbohidrat</td>
            <td width="35%"><?php
            $array_item = ['Rendah'=>'1','Cukup'=>'2','Tinggi'=>'3'];
            echo extract_radio_single_1($PRINSIP_DIET_2, $array_item);
            ?></td>
          </tr>
          <tr>  
            <td>Protein</td>
            <td><?php
            $array_item = ['Rendah'=>'1','Cukup'=>'2','Tinggi'=>'3'];
            echo extract_radio_single_1($PRINSIP_DIET_3, $array_item);
            ?></td>
            <td>Lemak</td>
            <td><?php
            $array_item = ['Rendah'=>'1','Cukup'=>'2','Tinggi'=>'3'];
            echo extract_radio_single_1($PRINSIP_DIET_4, $array_item);
            ?></td>
          </tr>
          <tr>  
            <td>Natrium</td>
            <td><?php
            $array_item = ['Rendah'=>'1','Cukup'=>'2','Tinggi'=>'3'];
            echo extract_radio_single_1($PRINSIP_DIET_5, $array_item);
            ?></td>
            <td >Vitamin & Mineral</td>
            <td><?php
            echo str_replace(['|'],[': '],$PRINSIP_DIET_6);
     
            ?></td>
          </tr>
          <tr>  
            <td>Cairan</td>
            <td><?php
   
           echo str_replace(['|'],[': '],$PRINSIP_DIET_7);
   
            ?></td>
            <td></td>
            <td></td>
          </tr>
        </table>    
      </td>
    </tr>
    
		 <tr>
      <td>Rencana Terapi Gizi</td>
      <td>
          <table width="100%" cellspacing="0" cellpadding="2" border="1">
          <tr>
            <td width="15%">Total Energi Expediture</td>
            <td width="35%"><?=$TERAPI_DIET_1?> kkal/hari</td>
          </tr>
          <tr>
            <td colspan="2">
                  <table width="100%" cellspacing="0" cellpadding="2" border="1">
                    <tr class="text-bold">
                      <td width="20%">Zat Gizi</td>
                      <td width="30%">Kebutuhan (%)</td>
                      <td width="20%">gr/hari</td>
                    </tr>
                    <tr>
                      <td>Karbohidrat</td>
                      <td><?=@$_terapi_diet2[0]?></td>
                      <td><?=@$_terapi_diet2[1]?></td>
                    </tr>
                    <tr>
                      <td>Protein</td>
                      <td><?=@$_terapi_diet3[0]?></td>
                      <td><?=@$_terapi_diet3[1]?></td>
                    </tr>
                    <tr>
                      <td>Lemak</td>
                      <td><?=@$_terapi_diet4[0]?></td>
                      <td><?=@$_terapi_diet4[1]?></td>
                    </tr>
                  </table>
            </td>
           
          </tr>
          <tr>
            <td width="15%">Natrium</td>
            <td width="35%"><?=$TERAPI_DIET_5?> mg/hr</td>
          </tr>
          <tr>
            <td width="15%">Cairan</td>
            <td width="35%"><?=$TERAPI_DIET_6?> L/hr</td>
          </tr>
          <tr>
            <td width="15%">Serat</td>
            <td width="35%"><?=$TERAPI_DIET_7?> g/hr</td>
          </tr>
        </table>
      </td>
    </tr>
		<tr>
      <td>Perubahan Diet</td>
      <td><?=$PERUBAHAN_DIET?></td>
    </tr>

</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td align="center" align="center" bgcolor="#DADADA" colspan="2"><strong>Rencana Monitoring dan Evaluasi</strong></td>
    </tr>
    <tr>
      <td width="20%">Rencana Tindak Lanjut</td>
      <td width="80%"><?php
      $array_item = ['Pasien mampu mengasup > 80% diet yang diberikan dari rumah sakit'=>'1'];
      echo extract_checkbox_val($RENCANA_TINDAK_LANJUT,$array_item);      
      ?></td>
    </tr>
    <tr>
      <td>Konsultasi</td>
      <td><?php
      $array_item = ['t Jantung'=>'1','Diabetes Melitius'=>'2','Rendah Protein'=>'3','Rendah Purin'=>'4','Rendah Garam'=>'5','Rendah Lemak'=>'6'];
      echo extract_checkbox_val($MATERI_KONSULTASI,$array_item);
   
      
      ?></td>
    </tr>
    <tr>
    <td>Monitoring dan Evaluasi</td>
    <td>
    <table width="100%" cellspacing="0" cellpadding="2" border="1">
         <tr class="text-bold">
          <td width="20%">Ket</td>
          <td width="15%">Monev 1 </td>
          <td width="15%">Monev 2</td>
          <td width="15%">Monev 3 </td>
          <td width="15%">Monev 4</td>
          <td width="15%">Monev 5</td>
         </tr>
          <tr>
            <td width="20%">Intake Diet</td>
            <td><?=@$_monev1[0]?></td>
            <td><?=@$_monev1[1]?></td>
            <td><?=@$_monev1[2]?></td>
            <td><?=@$_monev1[3]?></td>
            <td><?=@$_monev1[4]?></td>
          </tr>
          <tr>
            <td width="20%">Karbohidrat</td>
            <td><?=@$_monev2[0]?></td>
            <td><?=@$_monev2[1]?></td>
            <td><?=@$_monev2[2]?></td>
            <td><?=@$_monev2[3]?></td>
            <td><?=@$_monev2[4]?></td>
          
          </tr>
          <tr>
            <td width="20%">Protein</td>
            <td><?=@$_monev3[0]?></td>
            <td><?=@$_monev3[1]?></td>
            <td><?=@$_monev3[2]?></td>
            <td><?=@$_monev3[3]?></td>
            <td><?=@$_monev3[4]?></td>
          
          </tr>
          <tr>
            <td width="20%">Lemak</td>
            <td><?=@$_monev4[0]?></td>
            <td><?=@$_monev4[1]?></td>
            <td><?=@$_monev4[2]?></td>
            <td><?=@$_monev4[3]?></td>
            <td><?=@$_monev4[4]?></td>
          
          </tr>
          <tr>
            <td width="20%">GD</td>
            <td><?=@$_monev5[0]?></td>
            <td><?=@$_monev5[1]?></td>
            <td><?=@$_monev5[2]?></td>
            <td><?=@$_monev5[3]?></td>
            <td><?=@$_monev5[4]?></td>
          </tr>
          <tr>
            <td width="20%">Tekanan Darah</td>
            <td><?=@$_monev6[0]?></td>
            <td><?=@$_monev6[1]?></td>
            <td><?=@$_monev6[2]?></td>
            <td><?=@$_monev6[3]?></td>
            <td><?=@$_monev6[4]?></td>
          
          </tr>
          <tr>
            <td width="20%">Lain-lain : 
              <?=$MONEV_LAIN?>
            </td>
            <td><?=@$_monevlain1[0]?></td>
            <td><?=@$_monevlain1[1]?></td>
            <td><?=@$_monevlain1[2]?></td>
            <td><?=@$_monevlain1[3]?></td>
            <td><?=@$_monevlain1[4]?></td>
          
          </tr>
    

        </table>
			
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
         Ahli Gizi,<br>
         <?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
              echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
			?>
        </td>
    </tr>
</table><br>
 <div class="font9"><em>dicetak ke-<?php echo $this->mpenunjang->asgizi_print_counter($idxpasien,$idxdaftar,$koderm); ?> oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
      
    </div>
	 </td>
	</tr>
</tbody>
</table>

</body>
</html>	