<?php
$data=array();
$koderm_dr = 'RM IGD 1';
$diag_qry = $this->mrajal->asmedis_gd_lanjutan($idxpasien,$idxdaftar,$koderm_dr,'2');
   
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();						


$kasus_bl	= !empty($dvd['KASUS_BL']) ? $dvd['KASUS_BL'] : '';
$IDXTERAPI	= !empty($dvd['IDXTERAPI']) ? $dvd['IDXTERAPI'] : '';
$KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : '';
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] : '';
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : '';
$_arrvar_dokter = ['KDPOLYRUJUK','TINDAK_LANJUT',
'ALASAN_TINDAK_LANJUT',
'CATATAN_TINDAK_LANJUT'];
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
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'SUHU',
'PERNAFASAN'];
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
'MASALAH_KEPERAWATAN','STATUS_LOKALIS','KEBUTUHAN_PELAYANAN','DPJP_RANAP'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;						


$_arrvar_dokter = ['KUADRAN_1','KUADRAN_2','KUADRAN_3','KUADRAN_4','KUADRAN_5','KUADRAN_6','KUADRAN_7','KUADRAN_8','KUADRAN_9'];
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


<table   width="100%" cellspacing="2" cellpadding="4" border="1">
		<tr>
			<td bgcolor="#DADADA"><strong>III. ASESMEN AWAL MEDIS (DIISI OLEH DOKTER)</strong> 
			  Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                   <?php
								 $qd = $this->mrajal->dokter_x_diagnosis($idxdaftar,$koderm_dr);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')=='4') {
									    echo session()->get('nama');;
									 } else if (trim($rd['CREATED_BY'])!='0') {
										echo $this->simrs->get_nama_karyawan($rd['CREATED_BY']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='4') { 
								    echo session()->get('nama');;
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
        <td colspan="2" class="font12 bold"><strong>Subyektif</strong> </td>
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
<table width="100%" id="tblgambar" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
    <td colspan="2"><strong>Obyektif</strong><em> ( Pemeriksaan Fisik )</em></td>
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
     ?> <p>Pemeriksaan Fisik : <br><?=$STATUS_LOKALIS?></p>
     <?php include (APPPATH."Views/rajal/prints/inc.form_kuadran.php"); ?> 
    </td>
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
<?php include (APPPATH."Views/igd/prints/inc.print_konsul.php"); ?>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td width="20%">Saran / Anjuran</td>
    <td width="80%"><?php
    echo $SARAN;
    ?></td>
  </tr>
</table>		

<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
      
        </td>
        <td width="30%" align="center" valign="top">
         Dokter IGD,<br>
         <?php
            if ($created_by!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($created_by).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($created_by).')';
            endif; 
				?>
        </td>
    </tr>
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
