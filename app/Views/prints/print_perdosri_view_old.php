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
        
include APPPATH.'Views/headprint_perdosri_view.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
     &nbsp; &nbsp; 
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>Formulir Klaim Rawat Jalan <br> Layanan Kedokteran Fisik dan Rehabilitasi <u></strong></span> 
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
	<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
      <td colspan="6"><strong>I. Diisi oleh Pasien / Peserta</strong></td>
    </tr>
    <tr>
        <td width="20%">No. RM</td>
        <td width="1%">:</td>
        <td width="29%"><?=$nomr?></td>
        <td width="20%">Rujukan Dari</td>
        <td width="1%">:</td>
        <td width="29%"></td>
    </tr>
    <tr>
        <td>Nama Pasien</td>
        <td>:</td>
        <td><?=strtoupper($namapx)?> &nbsp; &nbsp;  &nbsp; (<?=$rpx[0]['JENISKELAMIN']?>)</td> 
        <td>Tanggal Rujukan</td> 
        <td>:</td>  
        <td></td>
    </tr> 
    <tr>
        <td>Tanggal Lahir</td>
        <td>: </td>
        <td><?=dateformatindo($rpx[0]['TGLLAHIR'],71)?></td> 
        <td></td> 
        <td></td>  
        <td></td>
    </tr> 
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td><?=$rpx[0]['ALAMAT']?> <?=$rpx[0]['NAMAKECAMATAN']?></td> 
        <td></td> 
        <td></td>  
        <td></td>
    </tr> 
    
  </table>
	<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
      <td colspan="6"><strong>II. Diisi oleh Dokter SpKFR</strong></td>
    </tr>
    <tr>
        <td width="20%">Tanggal Pelayanan</td>
        <td width="1%">:</td>
        <td width="79%"> <?=dateformatindo($tanggal_diag,71)?></td>
       
    </tr>
    <tr>
        <td>Keluhan Utama</td>
        <td>:</td>
        <td><?=$KELUHAN_UTAMA?></td> 
       
    </tr> 
    <tr>
        <td>Diagnosis Medis</td>
        <td>:</td>
        <td> <?php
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
                  <td width="3%">1.</td>
                  <td width="30%"><?=$diagnosa_medis1?></td>
                  <td><?=$icd10_name1_1?></td>
                 
                </tr>
              </table>
        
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
                    <td width="3%"><?=$k?>
                      .</td>
                    <td width="30%"><?=${"diagnosa_medis".$k}?></td>
                    <td><?=@${"icd10_name1_" . $k}?></td>
                   
                  </tr>
                </table>
                <?php
                $loop++;
                endif;
                }
                ?></td> 
       
    </tr> 
    <tr>
        <td>Tata Laksana KFR</td>
        <td>:</td>
        <td>	<?php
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
                  <td width="3%">1.</td>
                  <td width="30%"><?=$nama_icd91?></td>
                  <td><?=$icdcm_name1_1?></td>
                
                </tr>
              </table>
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
                    <td width="3%"><?=$l?>. </td>
                    <td width="30%"><?=@${"nama_icd9".$l}?></td>
                    <td><?=@${"icd9_name1_" . $l}?></td>
                  </tr>
                </table>
                <?php
                $loop1++;
                endif;
                }
                ?></td> 
       
    </tr> 
    <tr>
        <td>Frekuensi Tindakan / Siklus</td>
        <td>:</td>
        <td><?=$FREKUENSI_TERAPI?></td> 
       
    </tr> 
     <tr>
        <td>Anjuran</td>
        <td>:</td>
        <td><?=$ANJURAN?></td> 
       
    </tr> 
     <tr>
        <td>Sasaran / Goal</td>
        <td>:</td>
        <td><?=$SASARAN_TERAPI?></td> 
       
    </tr> 
     <tr>
        <td>Suspek Penyakit Akibat Kerja</td>
        <td>:</td>
        <td><?php
      $array_item = [ '0' => 'Tidak', '1' => 'Ya' ];
      echo extract_radio_text( @$PENYAKIT_AKIBAT_KERJA, $array_item );
   
    ?></td> 
       
    </tr> 
    
  </table>
				

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr valign="top">
      <td width="30%" align="center"> Tanda Tangan Pasien,<br>

      <p><?=$this->simrs->dsp_ttd_pasien($idxpasien)?></p>
      ( <?=strtoupper($namapx)?> )
      </td>
      <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="100"/>
      </td>
      <td width="30%" align="center">
        Kepanjen, <?=dateformatindo($tanggal_diag,71)?><br>
        Stempel RS dan Tanda Tangan dr. SpKFR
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
<div class="page1">
  <?php include APPPATH.'Views/headprint_perdosri_view.php'; ?>
  <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
      <td width="20%">No. RM</td>
      <td width="1%">:</td>
      <td width="79%"><?=$nomr?>
      
      </td>
    </tr>
     <tr>
      <td width="20%">Nama Pasien</td>
      <td width="1%">:</td>
      <td width="79%"><?=strtoupper($namapx)?> &nbsp; &nbsp;  &nbsp; (<?=$rpx[0]['JENISKELAMIN']?>)
      
      </td>
    </tr>
     <tr>
      <td width="20%">Diagnosa</td>
      <td width="1%">:</td>
      <td width="79%"> <?php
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
                  <td width="3%">1.</td>
                  <td width="30%"><?=$diagnosa_medis1?></td>
                  <td><?=$icd10_name1_1?></td>
                 
                </tr>
              </table>
        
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
                    <td width="3%"><?=$k?>
                      .</td>
                    <td width="30%"><?=${"diagnosa_medis".$k}?></td>
                    <td><?=@${"icd10_name1_" . $k}?></td>
                   
                  </tr>
                </table>
                <?php
                $loop++;
                endif;
                }
                ?>
      
      </td>
    </tr>
     <tr>
      <td width="20%">Permintaan Terapi</td>
      <td width="1%">:</td>
      <td width="79%"><?php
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
                  <td width="3%">1.</td>
                  <td width="30%"><?=$nama_icd91?></td>
                  <td><?=$icdcm_name1_1?></td>
                
                </tr>
              </table>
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
                    <td width="3%"><?=$l?>. </td>
                    <td width="30%"><?=@${"nama_icd9".$l}?></td>
                    <td><?=@${"icd9_name1_" . $l}?></td>
                  </tr>
                </table>
                <?php
                $loop1++;
                endif;
                }
                ?>
      
      </td>
    </tr>
  </table>
  <p>&nbsp;</p>
<?php

$qt = $this->db->query("SELECT a.IDXPASIEN,a.IDXDAFTAR,a.TANGGAL,a.ICD_9DOK,	
a.ICD_9DOK2,
a.ICD_9DOK3,
a.ICD_9DOK4,
a.ICD_9DOK5,
a.ICD_9DOK6,
a.ICD_9DOK7,
a.ICD_9DOK8,
a.ICD_9DOK9,
a.ICD_9DOK10,
a.NAMA_ICD9,  
a.NAMA_ICD92,
a.NAMA_ICD93, 
a.NAMA_ICD94,
a.NAMA_ICD95,
a.NAMA_ICD96,
a.NAMA_ICD97,
a.NAMA_ICD98,
a.NAMA_ICD99,
a.NAMA_ICD910,	
a.CREATED_BY
	 FROM t_diagnosadanterapi a 
			left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI
				WHERE a.IDXPASIEN ='".$idxpasien."' and a.STATUSID='1' and KDPOLY='18' ORDER BY a.IDXTERAPI DESC");
$total_tindakan = $qt->getNumRows();


if ($total_tindakan > 0 ) :
?>
<table width="100%" border="1" cellpadding="2" cellspacing="2" class="font11">
    <tr>
      <td width="3%" rowspan="2" align="center">No </td>
      <td width="50%" rowspan="2" align="center">Program</td>
      <td width="10%" rowspan="2" align="center">Tanggal</td>
      <td colspan="3" align="center">TTD</td>
    </tr>
   <tr>
      <td width="10%" align="center">Pasien</td>
      <td width="10%" align="center">Dokter</td>
       <td width="10%" align="center">Terapis</td>
    </tr>
    <?php $no =1;
    foreach ($qt->getResultArray() as $rt) {

      $qtp = $this->db->query("SELECT a.IDXPASIEN,a.created_by from t_diagnosakep a where a.IDXDAFTAR='".$rt['IDXDAFTAR']."' and a.STATUSID='1' and KDPOLY='18' ORDER BY a.id_diagnosakep DESC limit 1");
      if ($qtp->getNumRows() > 0) {
         $rtp = $qtp->getResultArray(); 
        $idfisioterapis = @$rtp[0]['created_by'];
      } else {
        $idfisioterapis = '';
      }
     
    ?>  
    <tr valign="top">
      <td width="3%" align="center"><?=$no?></td>
      <td width="50%" align="center"><?php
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
                  <td width="3%">- </td>
                  <td width="30%"><?=$nama_icd91?></td>
                  <td><?=$icdcm_name1_1?></td>
                
                </tr>
              </table>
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
                    <td width="3%">-  </td>
                    <td width="30%"><?=@${"nama_icd9".$l}?></td>
                    <td><?=@${"icd9_name1_" . $l}?></td>
                  </tr>
                </table>
                <?php
                $loop1++;
                endif;
                }
                ?></td>
      <td width="10%" align="center"><?=dateformatindo($rt['TANGGAL'],71)?></td>
      <td width="10%" align="center"><?=$this->simrs->dsp_ttd_pasien($idxpasien)?> <br> <?=strtoupper($namapx)?></td>
      <td width="10%" align="center"><?=$this->simrs->dsp_ttd_large($rt['CREATED_BY'])?> <br> <?=$this->simrs->get_nama_karyawan($rt['CREATED_BY'])?></td>
      <td width="10%" align="center"><?php if (!empty($idfisioterapis) && @$idfisioterapis!='') : echo $this->simrs->dsp_ttd_large($idfisioterapis). '<br>'. $this->simrs->get_nama_karyawan($idfisioterapis); endif; ?></td>
    </tr>
    <?php
    $no++;
    }
    ?>
</table>  
<?php
endif;
?>
<p>&nbsp;</p>
	<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>  
	 </td>
	</tr>
</tbody>
</table>				
</body>
</html>	