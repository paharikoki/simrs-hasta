<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php')?> 
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						
      
<?php
$koderm = 'RM-94e';
echo '<h5 class="pt-3 border-bottom">Asesmen Rehabilitasi Medis Rawat Jalan ('.$koderm.')</h5>';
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
$CLINICAL_IMPRESSION = !empty($dvd['CLINICAL_IMPRESSION']) ? $dvd['CLINICAL_IMPRESSION'] : 'Baik';
$SARAN_DIET = !empty($dvd['SARAN_DIET']) ? $dvd['SARAN_DIET'] : '';	

$CARA_MASUK = !empty($dvd['CARA_MASUK']) ? $dvd['CARA_MASUK'] : 'Jalan tanpa bantuan';		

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

$_arrvar_dokter = ['NYERI',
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

$NADI_NOTE = (!empty($rdata['NADI_NOTE']) OR @$rdata['NADI_NOTE']!='')?@$rdata['NADI_NOTE']:1;

$_arrvar_dokter = ['PENGHENTIAN_TINDAKAN','SARAN',
'PLANCARE',	
'KONDISI_NUTRISI',
'KESADARAN',
'PENUNJANG_LAB',
'PENUNJANG_RADIOLOGI',
'PENUNJANG_ECG',
'PENUNJANG_LAIN',
'MASALAH_MEDIS','STATUS_LOKALIS'];		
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
						
$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : curdate();
$TGL_KONTROL =(@$dvd['TGL_KONTROL']!='' && !empty($dvd['TGL_KONTROL'])) ? date('d-m-Y',strtotime($dvd['TGL_KONTROL'])) : '';
$POLY_KONTROL =(@$dvd['POLY_KONTROL']!='' && !empty($dvd['POLY_KONTROL'])) ? $dvd['POLY_KONTROL'] : $kdpoly;
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('H:i:s',strtotime($dvd['JAM_MULAI']))  :'';
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
//tindak lanjut
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');				
$jam_mulai1 = ($jam_mulai!='')?$jam_mulai  : curtime();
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



$sel1=$sel2='';
	include (APPPATH."Views/rajal/forms/inc.latest_pemeriksaan.php");					
 if ($jam_mulai=='') {
?>
<div class="row pb-2">  
	<div class="col text-center">
		<button type="button" class="mulai btn btn-info btn-md">MULAI PERIKSA</button> &nbsp; 
		<button type="button" class="batal btn btn-warning btn-md">BATAL PERIKSA</button>
	</div>
</div>
 <? } ?>
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
	<a href="<?=base_url()?>cetak/print_ringkasan_pulang_rajal?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&print=ok" target="_blank"> 
	<?=btn_print_small('btncetak_ringkasan','Resume Medis')?> 
</a>
<?php
	if ($kasus_bl=='1') {
		$url_print = 'print_asmedis_rehab_baru';
	}	 else {
		$url_print = 'print_asmedis_rehab_lama';
	}										 
?>												 
<a href="<?=base_url()?>rawatjalan/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
	<?=$btn_obat?>
<a href="<?=base_url()?>cetak/suratkontrol?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&khash=<?=$khash?>&print=ok" target="_blank"> <?=btn_print_small('btnsurat_kontrol','Cetak Surat Kontrol')?></a>
<?php 
	if($TINDAK_LANJUT==2) : 
		echo '<a href="'.base_url().'prints/surat_pengantar_ranap?idp='.$idxpasien.'&idx='.$idxdaftar.'&print=ok" target="_blank">'.btn_print_small('btnsuratranap','Cetak Surat Pengantar Ranap').'</a>'; 
	endif; 
?>
<a href="<?=base_url()?>prints/print_perdosri?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Perdosri')?> </a>
</div>
<br>
<?php } 

?>
    
</div>						
     <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatjalan/save_asmedis_rehab">

		<?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
		<?=hidden_('txtidkamar',$kdpoly)?>
		<?=hidden_('baru',$this->request->getGet('baru'))?>
		<?=hidden_('txtID', $IDXTERAPI)?>
		<?=hidden_('txtid_detail',$ID_DETAIL)?>
		<?=hidden_('txtkode_rm',$koderm)?> 
		<?=hidden_('txtkhash',$khash)?> 
		<?=hidden_('kdrujuk',$kdrujuk)?>
		<?=hidden_('kdcarabayar',$idcarabayar)?>
		<?=hidden_('txtjenis_layanan','3')?>
		<?=hidden_('txtnorawat',$norawat)?>
   
 <table class="table table-hover">
			<tr>
				<td width="20%">Jenis Kasus</td>
				<td>
<?php 
if ($this->request->getGet('baru')=='1') {
	$jenis_kasus = 1;
?>
<span class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Baru</span>  &nbsp; &nbsp;
<a href="<?=base_url()?>rawatjalan/asmedis_rehab?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=0" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Lama"><i class="far fa-circle"></i> Lama</a> 


<?php } else  if (!$this->request->getGet('baru') or $this->request->getGet('baru')=='0') {
	$jenis_kasus = 0; ?>
    
    <a href="<?=base_url()?>rawatjalan/asmedis_rehab?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=1" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Baru"><i class="far fa-circle"></i> Baru</a>  &nbsp; &nbsp;

<span class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Lama</span> 


<?php 
}
echo hidden_('seljenis_kasus',$jenis_kasus); ?> 
  
		</td>
	</tr>
</table>

  <?php
  if ($this->request->getGet('baru') and $this->request->getGet('baru')==1) {
    include (APPPATH."Views/rajal/forms/fasmedis_rajal_rehab.php");
  } else {
    include (APPPATH."Views/rajal/forms/fasmedis_rajal_rehab_lama.php");
  }
  ?>
   <div class="text-left p-2 sticky-save-button">
		 <?php
		 if ($total_rows > 0 ) {
								     if (session()->get('idprofesi')!='4') {
									   echo '';
									 }
								    else  if (trim($dvd['CREATED_BY'])!='0' && $dvd['CREATED_BY']==session()->get('idp') && session()->get('idprofesi')=='4') {
									    echo btn_submit();
									  }
									  else  if (trim($dvd['CREATED_BY'])=='0' && session()->get('idprofesi')=='4') {
									    echo btn_submit();
									  }  
									   else  if (trim($dvd['CREATED_BY'])!='0' && $dvd['CREATED_BY']!=session()->get('idp') && session()->get('idprofesi')=='4') {
									    echo '';
									  }  
									   
								  } else if ($total_rows==0 ) {
								    if (session()->get('idprofesi')=='4') { 
								    echo btn_submit();
									} else {
									echo '';
									}
			}
		 ?>
		 
		</div>
 </form>
 <p>&nbsp;</p>
            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<?php include (APPPATH."Views/rajal/forms/inc.as_script_new.php"); ?>		
	
<script>
function toTimeZone(time, zone) {
    var format = 'HH:mm:ss';
    return moment(time, format).tz(zone).format(format);
}

	
$(document).ready(function(){
   <?=$add_js?>
   $.ajaxSetup({
  async: true,
	cache: true 
 });
	
  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
  });
	

<?php if ($jam_mulai=='') {	?>        
$('form#myform').hide();
<?php } else { ?>
$('form#myform').show();	
<?php } ?>
 var d = new Date();

	 var curr_hour = d.getHours();
	 var curr_min = d.getMinutes();
	 var curr_sec = d.getSeconds();
	 var time = curr_hour + ":" + curr_min+ ":" + curr_sec;
	 var cur_time = toTimeZone(time,'Asia/Jakarta');
 $('button.mulai').on('click', function(event){
	 event.preventDefault();
	 $('form#myform').show().slideDown('fast');
	

$('button.mulai').hide(); 

	<?php if ($jam_mulai=='') { ?>
	$("#start_daftar").val(cur_time);
	$("#txttgl_periksa").val('<?=$tanggal_diag?>');
	<?php } else { ?>
	$("#start_daftar").val('<?=$jam_mulai?>');
	$("#txttgl_periksa").val('<?=$tanggal_diag?>');
		<?php } ?>

 })

$('button.batal,input[name=resetfrm]').on('click', function(event){
     event.preventDefault();
    
     //$("form#myform").trigger("reset");
     $(':input').not(':button, :submit, :reset, :hidden').removeAttr('checked').removeAttr('selected').not(':checkbox, :radio, select').val('');
          /*$("form#myform").each (function(){
              this.reset();
              $("form#myform")[0].reset();
          }); */
        <?php if ($total_rows==0) { ?> 
		    $('button.mulai').show();
        	$('form#myform').hide().slideUp('fast');
		<? } ?>
     });
	
$("#myform").validate( {
ignore: [],
rules: {

	"txtkeluhan_utama": {
		required: function(){CKEDITOR.instances.txtkeluhan_utama.updateElement();}
	},
	"txtriwayat_penyakit": {
		required: function(){CKEDITOR.instances.txtriwayat_penyakit.updateElement();}
	},
					"txtriwayat_obat": {
		required: function(){CKEDITOR.instances.txtriwayat_obat.updateElement();}
	},
					"txtplancare": {
		required: function(){CKEDITOR.instances.txtplancare.updateElement();}
	}
	
},
messages : {

"txtkeluhan_utama": { required: "Harus Diisi"},
"txtriwayat_penyakit": { required: "Harus Diisi"},
"txtriwayat_obat": { required: "Harus Diisi"},
"txtplancare": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

					if (element.attr("name")=="txtkeluhan_utama" && element.attr("name")=="txtriwayat_penyakit" && element.attr("name")=="txtriwayat_obat" && element.attr("name")=="txtplancare")
					{
										
							error.insertBefore("textarea.ckeditor");
					}

					else {
							error.insertAfter(element);
					}
				},
		submitHandler: function(form) {
				let $btn = $('button#save, input#save');
				$btn.filter('button').html(
						'<i class="fa fa-spinner fa-spin"></i> Loading...'
				);
				$btn.filter('input').val('Loading...');
				$btn.prop('disabled', true);
				form.submit();
    }
} );	
	
$(document).on('click','a#delklik',function() {
    var kode = $(this).attr('kode');
		var idxpasien = '<?php echo $idxpasien; ?>';
		var idxdaftar = '<?php echo $idxdaftar; ?>';
    //alert (kode);
	if(confirm('Apakah Mau Hapus Data ini?')){
		
		$.post('<?=base_url('rawatjalan/del_imgnotes')?>',{kode:kode,idxpasien:idxpasien,idxdaftar:idxdaftar},function(data){
		$('#dspimgnotes').load('<?=base_url('rawatjalan/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');
		$('html, body').animate({
        scrollTop: $('#dspimgnotes').offset().top
    }, 1000);
		});
	 } 
});

<?php include (APPPATH."Views/rajal/forms/inc.script_asmedis_default.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.script_btn_hasil.php"); ?>
<?php
if ($ID_DETAIL=='') {
   echo '$(\'textarea\').val(\'\');';
}
?>
	
<?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?>
	
});
</script>
<?= $this->endSection() ?>