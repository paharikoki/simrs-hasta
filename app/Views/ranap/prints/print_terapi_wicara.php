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
$koderm = 'RM-130a';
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
 
 $this->db->query("update t_terapi_wicara set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."' and JENIS_LAYANAN='4' and STATUSID='1' "); 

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
$sql1 = $this->mranap->qterapi_wicara($idxdaftar,$idxpasien);
     foreach ($sql1->getResultArray() as $rdata);
     $total_rows = $sql1->getNumRows();
$ID	= (!empty($rdata['ID']) OR @$rdata['ID']!='') ? $rdata['ID'] : '';
$IDRUANG = (!empty($rdata['IDRUANG']) OR @$rdata['IDRUANG']!='')?$rdata['IDRUANG']:$idkamar;
$KASUS_BL = (!empty($rdata['KASUS_BL']) OR @$rdata['KASUS_BL']!='')?$rdata['KASUS_BL']:'';
$DIAGNOSA = (!empty($rdata['DIAGNOSA']) OR @$rdata['DIAGNOSA']!='')?$rdata['DIAGNOSA']:'';
$DOKTER_PENGIRIM = (!empty($rdata['DOKTER_PENGIRIM']) OR @$rdata['DOKTER_PENGIRIM']!='')?$rdata['DOKTER_PENGIRIM']:'';
$KELUHAN_UTAMA = (!empty($rdata['KELUHAN_UTAMA']) OR @$rdata['KELUHAN_UTAMA']!='')?$rdata['KELUHAN_UTAMA']:'';
$RIWAYAT_PENYAKIT = (!empty($rdata['RIWAYAT_PENYAKIT']) OR @$rdata['RIWAYAT_PENYAKIT']!='')?$rdata['RIWAYAT_PENYAKIT']:'';

$_arrvar_perawat = ['BAHASA_1','BAHASA_2','BAHASA_KET_1','BAHASA_KET_2','BICARA_1','BICARA_2','BICARA_3','BICARA_4','BICARA_5','BICARA_KET_1',
'BICARA_KET_2','BICARA_KET_3','BICARA_KET_4','BICARA_KET_5'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;

$SUARA_1 = (!empty($rdata['SUARA_1']) OR @$rdata['SUARA_1']!='')?$rdata['SUARA_1']:'';
$SUARA_KET_1 = (!empty($rdata['SUARA_KET_1']) OR @$rdata['SUARA_KET_1']!='')?$rdata['SUARA_KET_1']:'';
$IRAMA_1 = (!empty($rdata['IRAMA_1']) OR @$rdata['IRAMA_1']!='')?$rdata['IRAMA_1']:'';
$IRAMA_KET_1 = (!empty($rdata['IRAMA_KET_1']) OR @$rdata['IRAMA_KET_1']!='')?$rdata['IRAMA_KET_1']:'';

$_arrvar_perawat = ['ORAL_1','ORAL_2','ORAL_3','ORAL_4','ORAL_KET_1','ORAL_KET_2','ORAL_KET_3','ORAL_KET_4'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;

$_arrvar_perawat = ['MAKAN_1','MAKAN_2','MAKAN_3','MAKAN_4','MAKAN_5','MAKAN_6','MAKAN_KET_1','MAKAN_KET_2','MAKAN_KET_3','MAKAN_KET_4','MAKAN_KET_5','MAKAN_KET_6'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;

$_arrvar_perawat = ['TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE',
'NADI_NOTE',											
'NADI',
'SUHU'];
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;		

$DIAGNOSA_TERAPI = (!empty($rdata['DIAGNOSA_TERAPI']) OR @$rdata['DIAGNOSA_TERAPI']!='')?$rdata['DIAGNOSA_TERAPI']:'';
$PROGRAM_TERAPI = (!empty($rdata['PROGRAM_TERAPI']) OR @$rdata['PROGRAM_TERAPI']!='')?$rdata['PROGRAM_TERAPI']:'';
$INTERVENSI = (!empty($rdata['INTERVENSI']) OR @$rdata['INTERVENSI']!='')?$rdata['INTERVENSI']:'';
$tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
$jam_mulai =  !empty($rdata['JAM_MULAI']) ? date('H:i:s',strtotime($rdata['JAM_MULAI'])) : '';
$jam_selesai=  !empty($rdata['JAM_SELESAI']) ? date('H:i:s',strtotime($rdata['JAM_SELESAI'])) : '';
$CREATED_BY = (!empty($rdata['CREATED_BY']) OR  @$rdata['CREATED_BY']!='') ? $rdata['CREATED_BY'] : '';

        
           include APPPATH.'Views/inc.header_label.php'; ?>

 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>ASESMEN TERAPI WICARA<u></strong></span> 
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
    <td width="40%">: <?=$namakamar?> / <?=$nott?></td>
			<td width="10%">Tgl MRS</td>
      <td>: <?=dateformatindo($tgl_masukrs_awal,92)?></td>
    </tr>
  </tbody>
</table>
<table  border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
		<tr>
			<td width="20%"><strong>DIISI OLEH FISIOTERAPIS</strong></td>
			<td>Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                  <?php
								 $qd = $this->mranap->perawat_terapi_wicara($idxdaftar,$idxpasien);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && (session()->get('idprofesi')==6 OR session()->get('idprofesi')==13)) {
									    echo session()->get('nama');
									 } else if (trim($rd['CREATED_BY'])!='0') {
                    echo $this->simrs->get_nama_karyawan($rd['CREATED_BY']);
									 
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')==6 OR session()->get('idprofesi')==13) { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Fisioterapis Yang Menangani';
									  }
								  }
								 ?>
                           
            
			</td>
		</tr>	 
</table>	 
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">

    <tr>
        <td colspan="2" class="bg-teal">Anamnesis</td>
    </tr>
    <tr>
			<td>Diagnosa Medis</td>
			<td><div class="row">
			   <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
					 <?=$DIAGNOSA?>
				</div>
				<div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 text-right">	
					Dokter pengirim 
				</div>
        <div class="col-xs-5 col-sm-5 col-md-5 col-lg-5">	
					<?=$this->simrs->get_nama_karyawan($DOKTER_PENGIRIM)?>
				</div>
				</div>
		  </td>
		</tr>
		
    <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo $KELUHAN_UTAMA;
        ?>
       </td>
    </tr>
     <tr>
        <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
        <td><?php
        echo $RIWAYAT_PENYAKIT;
        ?></td>
    </tr>
   
</table>
<?php include (APPPATH."Views/rajal/prints/inc.print_ttv_fisio.php"); ?>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="5%" align="center" valign="top"><strong>No.</strong></td>
      <td width="30%" align="center" valign="top"><strong>Program</strong></td>
      <td width="15%" align="center" valign="top"><strong>Nilai ( + / - )</strong></td>
      <td width="50%" align="center" valign="top"><strong>Keterangan</strong></td>
    </tr>
    <tr>
      <td width="5%" rowspan="3" valign="top">A</td>
      <td colspan="3"><strong>Bahasa</strong></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Reseptif</td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
            echo $BAHASA_1; 
        ?></td>
      <td width="50%"><?=$BAHASA_KET_1?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">
              Ekspresif
      </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
          
            echo $BAHASA_2; 
        ?></td>
      <td width="50%"><?=$BAHASA_KET_2?></td>
    </tr>
    <tr>
      <td width="5%" rowspan="6" valign="top">B</td>
      <td colspan="3"><strong>Bicara</strong></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">
              Vocal 
           </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
            echo $BICARA_1; 
        ?></td>
      <td width="50%"><?=$BICARA_KET_1?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Konsonan </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
            echo $BICARA_2; 
        ?></td>
      <td width="50%"><?=$BICARA_KET_2?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Syllable </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
            echo $BICARA_3; 
        ?></td>
      <td width="50%"><?=$BICARA_KET_3?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Kata</td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
            echo $BICARA_4; 
        ?></td>
      <td width="50%"><?=$BICARA_KET_4?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Kalimat</td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
            echo $BICARA_5; 
        ?></td>
      <td width="50%"><?=$BICARA_KET_5?></td>
    </tr>
    <tr>
      <td width="5%">C</td>
      <td width="30%"><strong>Suara</strong></td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
            echo $SUARA_1; 
        ?></td>
      <td width="50%"><?=$SUARA_KET_1?></td>
    </tr>
    <tr>
      <td width="5%">D</td>
      <td width="30%"><strong>Irama Kelancaran</strong></td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
            echo $IRAMA_1; 
        ?></td>
      <td width="50%"><?=$IRAMA_KET_1?></td>
    </tr>
    <tr>
      <td width="5%" rowspan="5" valign="top">E</td>
      <td colspan="3"><strong>Oral Motor</strong></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Lip protussion </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $ORAL_1; 
        ?></td>
      <td width="50%"><?=$ORAL_KET_1?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Lip retraction </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $ORAL_2; 
        ?></td>
      <td width="50%"><?=$ORAL_KET_2?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Tongue movement</td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $ORAL_3; 
        ?></td>
      <td width="50%"><?=$ORAL_KET_3?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Jaw movement </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $ORAL_4; 
        ?></td>
      <td width="50%"><?=$ORAL_KET_4?></td>
    </tr>
    <tr>
      <td width="5%" rowspan="7" valign="top">F</td>
      <td colspan="3"><strong>Makan dan Menelan </strong></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Fase Oral </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $MAKAN_1; 
        ?></td>
      <td width="50%"><?=$MAKAN_KET_1?></td>
    </tr>
    <tr>
      <td width="30%" align="right" valign="top">Chewing </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $MAKAN_2; 
        ?></td>
      <td width="50%"><?=$MAKAN_KET_2?></td>
    </tr>
    <tr>
      <td width="30%" align="right" valign="top">Sucking </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $MAKAN_3; 
        ?></td>
      <td width="50%"><?=$MAKAN_KET_1?></td>
    </tr>
    <tr>
      <td width="30%" align="right" valign="top">Moving </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $MAKAN_4; 
        ?></td>
      <td width="50%"><?=$MAKAN_KET_4?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Fase faringeal </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $MAKAN_5; 
        ?></td>
      <td width="50%"><?=$MAKAN_KET_5?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Fase esophageal </td>
      <td width="15%" align="center" valign="top" class="font14"><?php 
           
            echo $MAKAN_6; 
        ?></td>
      <td width="50%"><?=$MAKAN_KET_6?></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
      <td width="20%">Diagnosa Terapi Wicara</td>
      <td width="80%"><?php
      echo $DIAGNOSA_TERAPI;
      ?>
      </td>
  </tr>
  <tr>
      <td width="20%">Program Terapi Wicara</td>
      <td><?php
      echo $PROGRAM_TERAPI;
      ?></td>
  </tr>
  <tr>
      <td width="20%">Intervensi</td>
      <td><?php
      echo $INTERVENSI;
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
         Fisioterapis,<br>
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
 <div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
      </div>
	 </td>
	</tr>
</tbody>


</table>

</body>
</html>	