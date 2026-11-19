<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

.page-header, .page-header-space {
 
  height: 160px;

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


@page :first {
  margin-top:7px;
  margin-left: 5px;
	margin-right: 7px;
  size: portrait;
}

@page {
  margin-top:7px;
    margin-left: 5px;
	margin-right: 7px; 
  size: portrait;
}


.page,
.page1 {
    page-break-after: auto;
}

.page1 {
  page-break-before: always;
  break-before: page;
}

.page-break {
    display: block;
    height: 0;
    page-break-before: always;
    break-before: page;
}


 @media print {
   thead {display: table-header-group;} 
   tfoot {display: table-footer-group;}
   
   button {display: none;}
   
   body {margin: 0;}

   .page-break,
   .page1 {
     page-break-before: always !important;
     break-before: page !important;
   }

  
 

 
   
} 

</style>
<?php 
$koderm = 'RM-94e';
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
$data=array(); 
$koderm = 'RM-94e';
$diag_qry = $this->mrajal->asmedis($idxpasien,$idxdaftar,$koderm);
   
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();						

$kasus_bl	= !empty($dvd['KASUS_BL']) ? $dvd['KASUS_BL'] : '';
$IDXTERAPI	= !empty($dvd['IDXTERAPI']) ? $dvd['IDXTERAPI'] : '';
$KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : '';
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] : '';
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : '';
					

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


$_arrvar_dokter = ['RIWAYAT_ALERGI','CARA_MASUK','GCS',
'TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE',	
'NADI_NOTE',									 
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'SUHU',
'PERNAFASAN','OBYEKTIF_LAIN',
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
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		

$_arrvar_dokter = ['PENGHENTIAN_TINDAKAN','SARAN',
'PLANCARE',	
'KESADARAN',
'PENUNJANG_LAB',
'PENUNJANG_RADIOLOGI',
'PENUNJANG_ECG',
'PENUNJANG_LAIN',
'KEBUTUHAN_PELAYANAN'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;

$_arrvar_dokter = ['KDPOLYRUJUK','TINDAK_LANJUT',
'ALASAN_TINDAK_LANJUT',
'CATATAN_TINDAK_LANJUT','KEBUTUHAN_PELAYANAN','DPJP_RANAP','KDDOKTER_RUJUK_KLINIK'];
foreach ( $_arrvar_dokter as $val) :  
	${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;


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

$_arrvar_dokter = ['TERAPI','FREKUENSI_TERAPI',
'LAMA_TERAPI',	
'ANJURAN',
'EVALUASI_AWAL',
'EVALUASI_LANJUTAN',
'SASARAN_TERAPI','PENYAKIT_AKIBAT_KERJA'];		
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
$total_obat = $qobat->getNumRows() ;
$total_obat1 = $qobat1->getNumRows() ;


$btn_obat='';
if ($total_obat > 0 || $total_obat1 > 0) :
$btn_obat ='<a href="'.base_url().'cetak/print_resep_obat?idp='.$idxpasien.'&idx='.$idxdaftar.'&khash='.$khash.'&print=ok" target="_blank">
<button type="button" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Print Resep Obat</button></a> &nbsp; &nbsp;
';
endif;       
 ?>
<div class="page-header">
<?php include APPPATH.'Views/headprint_perdosri_view.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
     &nbsp; &nbsp; 
    </td>
 </tr>
  <tr>
    <td align="center">
      <span class="font14" align="center"><strong>Formulir Rawat Jalan KFR/Asesmen/Re-Asesmen/Protokol Terapi</strong></span> 
    </td>
  </tr>
</table>   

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
          <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
            <tr>
              <td colspan="6"><strong>Identitas Pasien</strong></td>
            </tr>
            <tr>
                <td width="15%">No. RM</td>
                <td width="1%">:</td>
                <td><?=$nomr?></td>
              
            </tr>
            <tr>
                <td>Nama Pasien</td>
                <td>:</td>
                <td><?=strtoupper($namapx)?> &nbsp; &nbsp;  &nbsp; (<?=$rpx[0]['JENISKELAMIN']?>)</td> 
              
            </tr> 
            <tr>
                <td>Tanggal Lahir</td>
                <td>: </td>
                <td><?=dateformatindo($rpx[0]['TGLLAHIR'],71)?></td> 
              
            </tr> 
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><?=$rpx[0]['ALAMAT']?> <?=$rpx[0]['NAMAKECAMATAN']?></td> 
            </tr> 
          </table>
          <br><br>
          <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
            <tr valign="top">
              <td class="bold"><em>Subjective</em></td>
              <td></td>
            </tr>
            <tr valign="top">
              <td class="bold"><em>Objective</em></td>
              <td></td>
            </tr>
            <tr valign="top">
              <td class="bold"><em>Assesment</em></td>
              <td></td>
            </tr>
            <tr valign="top">
              <td class="bold"><em>Planning</em></td>
              <td></td>
            </tr>
            <tr valign="top">
              <td class="bold"><em>Rencana Tindak Lanjut (Evaluasi/Rujuk/Selesai) *</em></td>
              <td></td>
            </tr>
          </table>
          <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
            <tr valign="top">
              <td width="30%" align="center">
              </td>
              <td align="center">
                ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="100"/>
              </td>
              <td width="30%" align="center">
                Kepanjen, <?=dateformatindo($tanggal_diag,71)?><br>
                Dokter Penanggung Jawab Pelayanan,
                <?php
                    if ($created_by!='') :
                    echo '<p>'.$this->simrs->dsp_ttd_large($created_by).'</p>';			 
                    echo '('.$this->simrs->get_nama_karyawan($created_by).')';
                    endif; 
                ?>
              </td>
            </tr>
          </table><br>
        
        </div> 
      </td>
    </tr>
  </tbody>
</table>  
         <div class="page-break"></div>
         
        <div class="page1">
          <?php include APPPATH.'Views/headprint_perdosri_view.php'; ?>
          <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
            <tr>
              <td colspan="6"><strong>Identitas Pasien</strong></td>
            </tr>
            <tr>
                <td width="15%">No. RM</td>
                <td width="1%">:</td>
                <td><?=$nomr?></td>
              
            </tr>
            <tr>
                <td>Nama Pasien</td>
                <td>:</td>
                <td><?=strtoupper($namapx)?> &nbsp; &nbsp;  &nbsp; (<?=$rpx[0]['JENISKELAMIN']?>)</td> 
              
            </tr> 
            <tr>
                <td>Tanggal Lahir</td>
                <td>: </td>
                <td><?=dateformatindo($rpx[0]['TGLLAHIR'],71)?></td> 
              
            </tr> 
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><?=$rpx[0]['ALAMAT']?> <?=$rpx[0]['NAMAKECAMATAN']?></td> 
            </tr> 
          </table>
          <br><br>
          <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
            <tr valign="top">
              <td class="bold"><em>Subjective</em></td>
              <td></td>
            </tr>
            <tr valign="top">
              <td class="bold"><em>Objective</em></td>
              <td></td>
            </tr>
            <tr valign="top">
              <td class="bold"><em>Assesment</em></td>
              <td></td>
            </tr>
            <tr valign="top">
              <td class="bold"><em>Planning</em></td>
              <td></td>
            </tr>
            <tr valign="top">
              <td class="bold"><em>Rencana Tindak Lanjut (Evaluasi/Rujuk/Selesai) *</em></td>
              <td></td>
            </tr>
          </table>
          <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
            <tr valign="top">
              <td width="30%" align="center">
              </td>
              <td align="center">
                ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="100"/>
              </td>
              <td width="30%" align="center">
                Kepanjen, <?=dateformatindo($tanggal_diag,71)?><br>
                Dokter Penanggung Jawab Pelayanan,
                <?php
                    if ($created_by!='') :
                    echo '<p>'.$this->simrs->dsp_ttd_large($created_by).'</p>';			 
                    echo '('.$this->simrs->get_nama_karyawan($created_by).')';
                    endif; 
                ?>
              </td>
            </tr>
          </table><br>
          <p>&nbsp;</p>
          <div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
        </div> 
    		
</body>
</html>	