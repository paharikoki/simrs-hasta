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
 
  height: 80px;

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

@page {
  margin-top:7px;
  margin-left: 5px;
	margin-right: 7px; 
  size: portrait;
}



@page :first {
  margin-top:7px;
  margin-left: 5px;
	margin-right: 7px;
  size: portrait;
}


.page {
  page-break-after: always;
}

.page1 { width: 99.9%;  page-break-after: always; }

 @media print {
   thead {display: table-header-group;} 
   tfoot {display: table-footer-group;}
   
   button {display: none;}
   
   body {margin: 0;}
 
   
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

<div class="page-header">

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
'SASARAN_TERAPI','PENYAKIT_AKIBAT_KERJA','RENCANA_TL_REHAB'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;

$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : date('Y-m-d');
$POLY_KONTROL =(@$dvd['POLY_KONTROL']!='' && !empty($dvd['POLY_KONTROL'])) ? $dvd['POLY_KONTROL'] : '';
	$TGL_KONTROL =(@$dvd['TGL_KONTROL']!='' && !empty($dvd['TGL_KONTROL'])) ? date('d-m-Y',strtotime($dvd['TGL_KONTROL'])) : '';
	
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
        
include APPPATH.'Views/headprint_perdosri_view.php'; ?>  
 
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
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tr> 
     <td align="right">
    &nbsp; &nbsp; 
     </td>
  </tr>
   <tr>
     <td align="center">
        <span class="font14" align="center"><strong><u>Formulir Rawat Jalan KFR/Asesmen/Re-Asesmen/Protokol Terapi <u></strong></span> 
     </td>
   </tr>
  </table>   
  <br>
	<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
      <td colspan="6"><strong>Identitas Pasien</strong></td>
    </tr>
    <tr>
      <td width="14%">No. Rekam Medis</td>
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
  <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11" style="margin-top: 10px;">
    <tr>
      <td><strong><em>Subjective</em></strong></td>
    </tr>
    <tr>
      <td style="padding-left: 15px;padding-bottom: 10px;">
       <?=replace_paragraf($KELUHAN_UTAMA)?>
      
      </td>
    </tr>
    <tr>
      <td><strong><em>Objective</em></strong></td>
    </tr>

    <tr>
      <td  style="padding-left: 15px;padding-bottom: 10px;">
        <?=replace_paragraf($OBYEKTIF_LAIN)?>
        <?php if (trim($PENUNJANG_LAB)!='' OR trim($PENUNJANG_RADIOLOGI)!='' OR trim($PENUNJANG_ECG)!='' OR trim($PENUNJANG_LAIN)!='') : ?>
         Pemeriksaan Penunjang : <br>
         <?php if (trim($PENUNJANG_LAB)!='') : ?>
          - <?=replace_paragraf($PENUNJANG_LAB)?>
         <?php endif; ?>
         <?php if (trim($PENUNJANG_RADIOLOGI)!='') : ?>
          - <?=replace_paragraf($PENUNJANG_RADIOLOGI)?><br>
         <?php endif; ?>
         <?php if (trim($PENUNJANG_ECG)!='') : ?>
          - <?=replace_paragraf($PENUNJANG_ECG)?><br>
         <?php endif; ?>
         <?php if (trim($PENUNJANG_LAIN)!='') : ?>
          - <?=replace_paragraf($PENUNJANG_LAIN)?>
         <?php endif; ?>
        <?php endif; ?>
       
      </td>
    </tr>
    <tr>
      <td><strong><em>Assessment</em></strong></td>
    </tr>
    <tr>
      <td style="padding-left: 15px;padding-bottom: 10px;"> Diagnosis :<br>
       	<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
        <tbody>
        
          <tr>
            <td width="50%" valign="top">
						<?php
            $loop = 1;
            $loop1 = 1;
            $icd10_name1 = $icd10_name1_1 = $icdcm_name1_1 = '';
            
              $qicd10 = $this->mapp->get_icd10_1($icd_code1);

              foreach ( $qicd10->getResultArray() as $ricd10 );
              if ( $qicd10->getNumRows() > 0 ) {
                $icd10_code1 = $ricd10[ 'KODE' ];
                $icd10_name1 = $ricd10[ 'JENIS_PENYAKIT' ];
                $icd10_name1_1 = $ricd10[ 'KODE' ] . ' - ' . $ricd10[ 'JENIS_PENYAKIT' ];
							}
              ?>
              <table width="100%" cellpadding="2" cellspacing="0" class="font11">
                <tr>
                  <td width="2%">-</td>
                  <td width="30%"><?=$diagnosa_medis1?></td>
                  <td><?=$icd10_name1_1?></td>
                 
                </tr>
              </table>
              <div id="add_item_1">
                <?php
                for ( $k = 2; $k <= 10; $k++ ) {
                  $ {"icd10_name" . $k} = '';
                  if ( $ {"diagnosa_medis" . $k}!='' OR $ {"icd_code" . $k} != '' ):
                    $qicd10_1 = $this->mapp->get_icd10_1( $ {"icd_code" . $k} );

                  foreach ( $qicd10_1->getResultArray() as $ricd10_1 );
                  if ( $qicd10_1->getNumRows() > 0 ) {
                    $ {"icd10_name" . $k} = $ricd10_1[ 'JENIS_PENYAKIT' ];
                    $ {"icd10_name1_" . $k}= ${"icd_code".$k}.'-'.${"icd10_name".$k};
                  }
                  ?>
                <table width="100%" cellpadding="2" cellspacing="0" class="font11">
                  <tr>
                    <td width="2%">-</td>
                    <td width="30%"><?=${"diagnosa_medis".$k}?></td>
                    <td><?=@${"icd10_name1_" . $k}?></td>
                   
                  </tr>
                </table>
                <?php
                $loop++;
                endif;
                }
                ?>
               
              </div>
              </td>
          </tr>
        </tbody>
      </table>
          
       
      </td>
    </tr>
    <tr>
      <td><strong><em>Planning</em></strong></td>
    </tr>
    <tr>
      <td style="padding-left: 15px;padding-bottom: 10px;">
       
          a. Goal of Treatment :
         <?=$SASARAN_TERAPI ?><br>
          b. Tindakan/Program Rehabilitasi Medik :
          <br>
         	<table border="0" cellpadding="2" cellspacing="0" class="font11" width="100%">
        <tbody >
          <tr>
            <td><?php
            $qicdcm = $this->mapp->get_icd9_1( $icdcm_code1 );
            $icdcm_name1 = '';
            foreach ( $qicdcm->getResultArray() as $ricdcm );
            if ( $qicdcm->getNumRows() > 0 ) {
              $icdcm_code1 = $ricdcm[ 'KODE' ];
              $icdcm_name1 = $ricdcm[ 'DESKRIPSI_PANJANG' ];
              $icdcm_name1_1 = $ricdcm[ 'KODE' ] . ' - ' . $ricdcm[ 'DESKRIPSI_PANJANG' ];
            }
            ?>
              <table width="100%" class="table table-hover">
                <tr>
                  <td width="2%">-</td>
                  <td width="30%"><?=$nama_icd91?></td>
                  <td><?=$icdcm_name1_1?></td>
                
                </tr>
              </table>
              <div id="add_item_2">
                <?php
                for ( $l = 2; $l <= 10; $l++ ) {
                  $ {
                    "icdcm_name" . $l
                  } = '';
                  if ( $ {"nama_icd9" . $l}!='' OR ${"icdcm_code" . $l} != ''):
                
                    $qicdcm_1 = $this->mapp->get_icd9_1( $ {
                      "icdcm_code" . $l
                    } );

                  foreach ( $qicdcm_1->getResultArray() as $ricdcm_1 );
                  if ( $qicdcm_1->getNumRows() > 0 ) {
                    $ {
                      "icdcm_name" . $l
                    } = $ricdcm_1[ 'DESKRIPSI_PANJANG' ];
                    $ {"icd9_name1_" . $l}= ${"icdcm_code".$l}.'-'.${"icdcm_name".$l};
                  }
                  ?>
                <table width="100%" class="table table-hover" id="icd9Div">
                  <tr>
                    <td width="2%">-</td>
                    <td width="30%"><?=@${"nama_icd9".$l}?></td>
                    <td><?=@${"icd9_name1_" . $l}?></td>
                  </tr>
                </table>
                <?php
                $loop1++;
                endif;
                }
                ?>
              </div>
             </td>
          </tr>
        </tbody>
      </table>
          c. Edukasi : <?=$ANJURAN?><br>
          d. Frekuensi Kunjungan : 
           <?=$FREKUENSI_TERAPI ?> <?php if ($LAMA_TERAPI!='') echo ' selama '.$LAMA_TERAPI ?><br>
        
      </td>
    </tr>
    <tr>
      <td><strong><em>Rencana Tindak Lanjut (Evaluasi/Rujuk/Selesai)*</em></strong></td>
    </tr>
    <tr>
      <td style="padding-left: 15px;padding-bottom: 10px;">
       <?= $RENCANA_TL_REHAB ?>
      </td>
    </tr>
  </table>
				

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr valign="top">
      <td width="30%" align="center"> 
      </td>
      <td align="center">
      </td>
      <td width="30%" align="left">
        Kepanjen, <?=dateformatindo($tanggal_diag,71)?><br>
        Dokter Penanggung Jawab Pelayanan<br>
       <?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
				?>
      </td>
    </tr>
</table><br>
			
</div>
<div class="page1">


  <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tr> 
      <td align="right">
      &nbsp; &nbsp; 
      </td>
  </tr>
    <tr>
      <td align="center">
            <span class="font14" align="center"><strong><u>Lembar Program Terapi/Pendampingan/Sebelum dan Sesudah Sesi Rehabilitasi<u></strong></span> 
      </td>
    </tr>
  </table>   
  <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11" style="margin-top: 15px;">
    <tr>
      <td width="14%">No. RM</td>
      <td width="1%">:</td>
      <td width="85%"><?=$nomr?>
      
      </td>
    </tr>
    <tr>
      <td>Nama Pasien</td>
      <td>:</td>
      <td><?=strtoupper($namapx)?> &nbsp; &nbsp;  &nbsp; (<?=$rpx[0]['JENISKELAMIN']?>)
      
      </td>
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
 <?php   
$koderm = 'RM-59'; 
    $sql1 = $this->db->query("SELECT a.*,b.* FROM t_diagnosakep a 
left join t_detail_diagnosakep b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
	WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and STATUSID='1' and KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");		
     foreach ($sql1->getResultArray() as $rdata);
     $total_rows = $sql1->getNumRows();
     $id_diagnosakep	= !empty($rdata['id_diagnosakep']) ? $rdata['id_diagnosakep'] : '';
			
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
		'RIWAYAT_ALERGI'];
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
'PERNAFASAN'];
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
												
	
$_arrvar_perawat =['PEMERIKSAAN_PENUNJANG','OEDEM',	
'ATROPI',	
'DEKUBITUS',	
'TONUS',
'APHASIA',	
'NERVUS_CRANIALIS',	
'AUSKULTASI',	
'PEMERIKSAAN_KHUSUS',	
'IMPARTEMENT',	
'FUNCTIONAL_LIMITATION',	
'RENCANA_INTERVENSI',	
'INTERVENSI'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
						
	     $TGL_KONTROL =!empty($rdata['TGL_KONTROL']) ? date('d-m-Y',strtotime($rdata['TGL_KONTROL'] )): '';
		  $tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
      $jam_mulai =  !empty($rdata['jam_mulai']) ? date('H:i:s',strtotime($rdata['jam_mulai'])) : '';
	     $jam_selesai =  !empty($rdata['jam_selesai']) ? date('H:i:s',strtotime($rdata['jam_selesai'])) : '';
?>
    
    <tr>
      <td style="padding-top: 10px;"><strong><em>Subjective</em></strong></td>
    </tr>
    <tr>
      <td style="padding-left: 15px;padding-bottom: 10px;">
       
         <?=replace_paragraf($ANAMNESIS)?>
        
      </td>
    </tr>
    <tr>
      <td><strong><em>Objective</em></strong> </td>
    </tr>
    <tr>
      <td style="padding-left: 15px;padding-bottom: 10px;">
         <?=replace_paragraf($PEMERIKSAAN_KHUSUS)?> 
         <?php if (trim($PEMERIKSAAN_PENUNJANG)!='') : ?>
         <br>Pemeriksaan Penunjang : <br>
         <?=replace_paragraf($PEMERIKSAAN_PENUNJANG)?>
         <?php endif; ?>
        
      </td>
    </tr>
    <tr>
      <td><strong><em>Assessment</em></strong></td>
    </tr>
    <tr>
      <td style="padding-left: 15px;padding-bottom: 10px;">
      <?=replace_paragraf($IMPARTEMENT)?><br>
      <?=replace_paragraf($FUNCTIONAL_LIMITATION)?><br>
        
      </td>
    </tr>
    <tr>
      <td><strong><em>Procedure</em></strong></td>
    </tr>
    <tr>
      <td style="padding-left: 15px;padding-bottom: 10px;">
        <?=replace_paragraf($RENCANA_INTERVENSI)?><br>
         <?=replace_paragraf($INTERVENSI)?><br>
     
      </td>
    </tr>
  </table>
<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr valign="top">
     
      <td width="30%" align="left">
        Kepanjen, <?=dateformatindo($tanggal_diag,71)?><br>
       Dokter Penanggung Jawab Pelayanan<br>
       <?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
				?>
      </td>
      <td align="center" width="40%">
      </td>
       <td width="30%" align="left"> Tim Rehabilitasi Medik<br>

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

	 </td>
	</tr>
</tbody>
</table>	
</div>  			
</body>
</html>	