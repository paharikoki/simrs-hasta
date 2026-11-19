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
$koderm =  'RM-15b';
$data=array(); 
$diag_qry = $this->mrajal->asmedis_for_sharing_data($idxpasien,$idxdaftar);
   
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();						


$kasus_bl	= !empty($dvd['KASUS_BL']) ? $dvd['KASUS_BL'] : '';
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
$KONSULTASI_KEPADA	= !empty($dvd['KONSULTASI_KEPADA']) ? $dvd['KONSULTASI_KEPADA'] : '';
$KONSULTASI_JAM	= !empty($dvd['KONSULTASI_JAM']) ? $dvd['KONSULTASI_JAM'] : '';
$KONSULTASI_SITUATION	= !empty($dvd['KONSULTASI_SITUATION']) ? $dvd['KONSULTASI_SITUATION'] : '';
$KONSULTASI_BACKGROUND	= !empty($dvd['KONSULTASI_BACKGROUND']) ? $dvd['KONSULTASI_BACKGROUND'] : '';
$KONSULTASI_ASESMEN	= !empty($dvd['KONSULTASI_ASESMEN']) ? $dvd['KONSULTASI_ASESMEN'] : '';
$KONSULTASI_RECOMMENDATION	= !empty($dvd['KONSULTASI_RECOMMENDATION']) ? $dvd['KONSULTASI_RECOMMENDATION'] : '';
$KONSULTASI_JAWABAN	= !empty($dvd['KONSULTASI_JAWABAN']) ? $dvd['KONSULTASI_JAWABAN'] : '';
$KONSULTASI_TAMBAHAN_JAWABAN	= !empty($dvd['KONSULTASI_TAMBAHAN_JAWABAN']) ? $dvd['KONSULTASI_TAMBAHAN_JAWABAN'] : '';
$KONSULTASI_JAWABAN_NIP= !empty($dvd['KONSULTASI_JAWABAN_NIP']) ? $dvd['KONSULTASI_JAWABAN_NIP'] : '';
$KONSULTASI_JAWABAN_DATE= !empty($dvd['KONSULTASI_JAWABAN_DATE']) ? $dvd['KONSULTASI_JAWABAN_DATE'] : '';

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
'PERNAFASAN','STATUS_LOKALIS','DIAGNOSA_MEDIS'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		

$_arrvar_dokter = ['PENGHENTIAN_TINDAKAN','SARAN',
'PLANCARE',	
'KONDISI_NUTRISI',
'KESADARAN',
'PENUNJANG_LAB',
'PENUNJANG_RADIOLOGI',
'PENUNJANG_ECG',
'PENUNJANG_LAIN',
'MASALAH_MEDIS',
'MASALAH_KEPERAWATAN','STATUS_LOKALIS','KEBUTUHAN_PELAYANAN','DPJP_RANAP','SARAN_RANAP'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		



$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : date('Y-m-d');
$PERLU_KONTROL = (!empty($dvd['PERLU_KONTROL']) OR @$dvd['PERLU_KONTROL']!='')?@$dvd['PERLU_KONTROL']:'1';
$TGL_KONTROL =(@$dvd['TGL_KONTROL']!='' && !empty($dvd['TGL_KONTROL'])) ? date('d-m-Y',strtotime($dvd['TGL_KONTROL'])) : '';
$created_by = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY']: '';	
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('H:i:s',strtotime($dvd['JAM_MULAI']))  : '';
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');
$jam_mulai1 = ($jam_mulai!='')?date('H:i:s',strtotime($dvd['JAM_MULAI']))  : date('H:i:s');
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

        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
      <?=$koderm?> &nbsp; &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>RINGKASAN PULANG  </u> </strong><br> <i>RESUME MEDIS</i></span> 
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
				<br>
		<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
			<tbody>
				<tr>
					<td width="10%">Klinik / Ruang</td>
					<td width="20%">: <?=$nama_kamar?></td>
					<td width="10%">Tgl MRS</td>
					<td width="20%">: <?=dateformatindo($tgl_mrs,71)?></td>
					<td width="10%">Cara Bayar</td>
					<td width="30%">: <?=$carabayar?>
										</td>
				</tr>
			</tbody>
</table>		
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
		<tr>
			<td width="20%">
				Keluhan Utama & Riwayat Penyakit
			</td>	
			<td width="80%">
				<?php   
				echo $KELUHAN_UTAMA; 
				if ($RIWAYAT_PENYAKIT != '') {
					echo '<br>'.$RIWAYAT_PENYAKIT;
				}
				?>
				

			</td>	
		</tr>	
			<tr>
			<td width="20%">
			Riwayat Alergi
			</td>	
			<td width="80%">
				<?php
   		echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$RIWAYAT_ALERGI);
    ?>
			</td>	
		</tr>	
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">										
	<tr>
			<td>
			Tanda Tanda Vital
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
      <tr class="border-bottom">
        <td width="15%">Tekanan Darah</td>
        <td width="35%"><?php
       
            echo 'Sistole :'.$TEKANAN_DARAH.' mmHg <br>';
					echo 'Diastole :'.$TEKANAN_DARAH_DIASTOLE.'  mmHg';
          ?></td>
        <td width="15%">Berat Badan</td>
        <td width="35%"><?php
          echo $BERAT_BADAN;
          ?>
          kg</td>
      </tr>
      <tr>
        <td>Nadi</td>
        <td><?php
            echo $NADI.'  x/menit';
					 echo ' ('; 
					 echo $NADI_NOTE=='1'?'Reguler':'Ireguler'; 
					 echo ')';
          ?></td>
        <td>Tinggi Badan</td>
        <td><?php
          echo $TINGGI_BADAN;
          ?>
          cm</td>
      </tr>
      <tr>
        <td>Suhu</td>
        <td><?php
          echo $SUHU;
          ?>
          <sup>&deg;</sup>C</td>
        <td>IMT </td>
        <td><?php
          echo $IMT;
          ?></td>
      </tr>
      <tr>
        <td>RR</td>
        <td><?php
          echo $PERNAFASAN;
          ?>
          x/menit</td>
        <td>SpO2</td>
        <td><?php
          echo $SPO2;
          ?>
          %</td>
      </tr>
    </table></td>


			
	</tr>	

</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
		<tr>
			<td width="20%">
				Diagnosa
			</td>	
			<td width="80%">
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
											<td width="5%">1.</td>
											<td width="30%"><?=@$diagnosa_medis1?></td>
											<td><?=@$icd10_name1_1?></td>
										
										</tr>
									</table>
							
										<?php
										for ( $k = 2; $k <= 10; $k++ ) {
											$ {"icd10_name" . $k} = '';
											if ( $ {"diagnosa_medis" . $k}!='' OR $ {"icd_code" . $k} != '' ):
												$qicd10_1 = $this->mapp->get_icd10_1( $ {"icd_code" . $k} );

											foreach ( $qicd10_1->getResultArray() as $ricd10_1 );
											if ( $qicd10_1->getNumRows() > 0 ) {
												$ {"icd10_name" . $k} = @$ricd10_1[ 'JENIS_PENYAKIT' ];
												$ {"icd10_name1_" . $k}= ${"icd_code".$k}.'-'.${"icd10_name".$k};
											}
											?>
										<table width="100%" cellpadding="2" cellspacing="0" class="font11">
											<tr>
												<td width="5%"><?=$k?>
													.</td>
												<td width="30%"><?=@${"diagnosa_medis".$k}?></td>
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
			<td width="20%">
			Tindakan
			</td>	
			<td width="80%">
				<?php
				  if ($nama_icd91 != '' ) : 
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
                  <td width="5%">1.</td>
                  <td width="30%"><?=@$nama_icd91?></td>
                  <td><?=@$icdcm_name1_1?></td>
                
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
                    <td width="5%"><?=$l?>. </td>
                    <td width="30%"><?=@${"nama_icd9".$l}?></td>
                    <td><?=@${"icd9_name1_" . $l}?></td>
                  </tr>
                </table>
                <?php
                $loop1++;
                endif;
                }
                
          endif;  
					?>
			</td>	
		</tr>	
		<tr>
			<td width="20%">
			Pemeriksaan Penunjang
			</td>	
			<td width="80%">
				<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tr>
						<td width="20%">Laboratorium <br>
						<?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'1')?><br>
							<?=$this->simrs->button_hasilpa($idxpasien,$idxdaftar)?><br>
					</td>
						<td width="80%"><?php
						echo $PENUNJANG_LAB;
						?></td>
					</tr>
					<tr>
						<td width="20%">Radiologi<br>
						<?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'1')?></td>
						<td><?php
						echo $PENUNJANG_RADIOLOGI;
						?></td>
					</tr>
					<tr>
						<td width="20%">ECG <br>
							<?=$this->simrs->button_hasil_ecg($idxpasien,$idxdaftar,'1')?></td>
						<td><?php
						echo $PENUNJANG_ECG;
						?></td>
					</tr>
					<tr>
						<td width="20%">Lain-lain <br><?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'1')?></td>
						<td><?php
						echo $PENUNJANG_LAIN;
						?></td>
					</tr>
				</table>
			</td>	
		</tr>	
		<tr>
			<td width="20%">
			Terapi / Pengobatan
			</td>	
			<td width="80%">
			<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
				 <tr>
    <td colspan="6"><strong><u>PEMBERIAN OBAT / INFUS</u></strong> &nbsp; 
      </td>
  </tr>
			<tr>
				<td width="5%">&nbsp;</td>
				<td width="35%">Nama Obat / Cairan</td>
				<td width="10%">Jumlah</td>
				<td width="10%">Signa</td>
				<td width="10%">Rute</td>
				<td width="10%">Waktu / Jam</td>
			</tr>
		
		<?php
		$btn_minus = $open_div = $closed_div = '';
		$table_div = '';
		$arr_rute = rute_obat();
		$qtot = $this->mrajal->terapi_obat( $idxpasien, $idxdaftar );
		$total = $qtot->getNumRows();
		$btn_minus = 1;
		if ( $total > 0 ) {
			$i = 0;
			foreach ( $qtot->getResultArray() as $row ) {
				$j = $i + 1;

				if ( $j >= 1 ) {
					$btn_minus = $j;
					$open_div = ' <div id="add_item_3">';
					$closed_div = '</div>';
					$table_div = 'id="obatDiv"';
				}
				//echo $open_div;

				?>
	
			<tr>
				<td width="5%"><?=$btn_minus?>.</td>
				<td width="35%"><?=$row['NAMA_OBAT']?></td>
				<td width="10%"><?=$row['JUMLAH']?></td>
				<td width="10%"><?=$row['SIGNA']?></td>
				<td width="10%"><?=$row['RUTE']?></td>
				<td width="10%"><?=@$row['WAKTU']?></td>
			</tr>
		
		<?php
		$i++;
		}
		echo $open_div . $closed_div;
		}
		?> </table>
		<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
<tr>
	<td><strong><u>PEMBERIAN OBAT RACIKAN</u></strong> </td>
</tr>
<tr>
	<td><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
			<tr>
				<td width="5%">&nbsp;</td>
				<td width="35%">Nama Obat / Cairan</td>
				<td width="20%">Bentuk Racikan</td>
				<td width="10%">Jumlah</td>
				<td width="10%">Signa</td>
			</tr>
		
		<?php
		$btn_minus = $open_div = $closed_div = '';
		$table_div = '';

		$qtot = $this->mrajal->terapi_obat_racikan( $idxpasien, $idxdaftar );
		//$qtpl = $this->mrajal->tpl_obat_racikan();
		$total = $qtot->getNumRows();
		$btn_minus = 1;
		if ( $total > 0 ) {
			$i = 0;
			foreach ( $qtot->getResultArray() as $row ) {
				$j = $i + 1;

				if ( $j >= 1 ) {
					$btn_minus = $j;
					$open_div = ' <div id="add_item_4">';
					$closed_div = '</div>';
					$table_div = 'id="obatracikanDiv"';
				}
				//echo $open_div;

				?>
			<tr>
				<td width="5%"><?=$btn_minus?>
					.</td>
				<td width="35%">
		<?php echo nl2br(str_replace(['#'],[' + '],$row['NAMA_OBAT']));?>
				</td>
				<td width="20%"><?=$row['BENTUK_RACIKAN']?></td>
				<td width="10%"><?=$row['JUMLAH']?></td>
				<td width="10%"><?=$row['SIGNA']?></td>
			</tr>
		
		<?php
		$i++;
		}
		echo $open_div . $closed_div;
		}
		?> </table>
		</td>	
		
	</tr>	

</table>
		</td>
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
         Kepanjen, <?=dateformatindo($tanggal_diag,71)?><br>
         DPJP,<br>
         <?php
            if ($created_by!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($created_by).'</p>';			 
           echo '('.$this->simrs->get_nama_karyawan($created_by).')<br>';
            endif; 
			?>

       
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>

</table>				
</body>
</html>	