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
      <h3 class="card-title">E-MEDICAL RECORD GAWAT DARURAT</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						
   
            <?php 	
$koderm = 'RM IGD 1';
echo ' <h5 class="pt-3 border-bottom">Asesmen Keperawatan Gawat Darurat ('.$koderm.')</h5>';
$qt = $this->mrajal->triase_for_sharing_data($idxpasien,$idxdaftar);
foreach ($qt->getResultArray() as $rt);						
$cek_triase = $qt->getNumRows();	
if ($cek_triase > 0 ) { 

	$sql1 =$this->mrajal->asperawat($idxpasien,$idxdaftar,$koderm);	
	$total_rows = $sql1->getNumRows();
	foreach ($sql1->getResultArray() as $rdata);	
	

	$id_diagnosakep	= !empty($rdata['id_diagnosakep']) ? $rdata['id_diagnosakep'] : '';
	$id_kategori	= !empty($rdata['id_kategori']) ? $rdata['id_kategori'] : '11';					
	$_arrvar_perawat = ['id_diagnosis','id_penyebab','id_gejala','id_kriteria_luaran','id_kriteria_hasil','id_int_observasi','id_int_terapeutik','id_int_edukasi','id_int_kolaborasi','id_imp_observasi','id_imp_terapeutik','id_imp_edukasi','id_imp_kolaborasi']; 	
											

	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
	endforeach;
						
		$KASUS_BL_PERAWAT = !empty($rdata['KASUS_BL'])?$rdata['KASUS_BL']:'';
		$JENIS_PELAYANAN	= (!empty($rdata['JENIS_PELAYANAN']) OR @$rdata['JENIS_PELAYANAN']!='') ? $rdata['JENIS_PELAYANAN'] : @$rt['JENIS_PELAYANAN'];				
		$ANAMNESIS	= (!empty($rdata['ANAMNESIS']) OR @$rdata['ANAMNESIS']!='')? $rdata['ANAMNESIS'] : @$rt['KELUHAN_UTAMA'];
		$AUTO_ANAMNESIS	= !empty($rdata['AUTO_ANAMNESIS']) ? $rdata['AUTO_ANAMNESIS'] : '';
		$HETERO_ANAMNESIS	= !empty($rdata['HETERO_ANAMNESIS']) ? $rdata['HETERO_ANAMNESIS'] : '';
		$HETERO_ANAMNESIS_DARI	= !empty($rdata['HETERO_ANAMNESIS_DARI']) ? $rdata['HETERO_ANAMNESIS_DARI'] : '';
		$HETERO_ANAMNESIS_HUBUNGAN	= !empty($rdata['HETERO_ANAMNESIS_HUBUNGAN']) ? $rdata['HETERO_ANAMNESIS_HUBUNGAN'] : '';
		$CARA_MASUK	= !empty($rdata['CARA_MASUK']) ? $rdata['CARA_MASUK'] : 'Jalan tanpa bantuan';
		$KDPOLY= !empty($rdata['KDPOLY']) ? $rdata['KDPOLY'] : '';
		$created_by= !empty($rdata['created_by']) ? $rdata['created_by'] : '';	
		$ID_DETAIL= !empty($rdata['ID_DETAIL']) ? $rdata['ID_DETAIL'] : '';	
		$RIWAYAT_ALERGI = (!empty($rdata['RIWAYAT_ALERGI']) OR @$rdata['RIWAYAT_ALERGI']!='')? $rdata['RIWAYAT_ALERGI'] : @$rt['ALERGI'];
						

		$_arrvar_perawat = ['RIWAYAT_PENYAKIT',
		'RIWAYAT_PENGOBATAN',
	
		'RIWAYAT_KELAHIRAN',
		'BB_LAHIR',	
		'EVALUASI_S',
		'EVALUASI_O',
		'EVALUASI_A',
		'EVALUASI_P'];
		 foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
		 endforeach;

	$_arrvar_perawat = ['GCS',
	'TEKANAN_DARAH',
	'TEKANAN_DARAH_DIASTOLE',		
	'NADI_NOTE',											
	'SPO2',
	'NADI',
	'SUHU',
	'PERNAFASAN','GDS'];
	foreach ( $_arrvar_perawat as $val) :  
					${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:@$rt[''.$val.''];
	endforeach;		
							
	$_arrvar_perawat = ['TINGGI_BADAN',
	'BERAT_BADAN',
	'IMT',
	'NYERI',
	'SKALA_NYERI',
	'SKOR_NYERI',
	'PEMICU_NYERI',
	'MENJALAR_NYERI',
	'KUALITAS_NYERI',
	'FAKTOR_NYERI',
	'FREKUENSI_NYERI',
	'LAMA_NYERI',
	'LOKASI_NYERI','SKOR_CPOT'];
	foreach ( $_arrvar_perawat as $val) :  
					${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
	endforeach;								
													

	$RESIKO_MALNUTRISI_1	= !empty($rdata['RESIKO_MALNUTRISI_1']) ? $rdata['RESIKO_MALNUTRISI_1'] : 'Tidak ada penurunan berat badan#0';
	$_arrvar_perawat =['RESIKO_MALNUTRISI_2',
	'RESIKO_MALNUTRISI_3',
	'RESIKO_MALNUTRISI_4',
	'RESIKO_MALNUTRISI_PENYAKIT',
	'RESIKO_MALNUTRISI_SKOR'];
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
	endforeach;						
							
	$_arrvar_perawat =['RESIKO_JATUH',
	'RESIKO_JATUH_1',
	'RESIKO_JATUH_2',
	'RESIKO_JATUH_SKOR'];		
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
	endforeach;				
							
	$_arrvar_perawat =['MASALAH_SOSIAL',
	'MASALAH_SPIRITUAL',
	'MASALAH_BAHASA',
	'MASALAH_EKONOMI',
	'MASALAH_PSIKOLOGI',
	'MASALAH_KEYAKINAN'];	
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
	endforeach;								
		
	$JALAN_NAFAS	= !empty($rdata['JALAN_NAFAS']) ? $rdata['JALAN_NAFAS'] : 'Paten';
	$POLA_NAFAS	= !empty($rdata['POLA_NAFAS']) ? $rdata['POLA_NAFAS'] : 'Normal';	
	$SIRKULASI	= !empty($rdata['SIRKULASI']) ? $rdata['SIRKULASI'] : 'Nadi kuat dan regular';							
	$AKRAL	= !empty($rdata['AKRAL']) ? $rdata['AKRAL'] : 'Hangat';	
	$JALAN_NAFAS_AFTER	= !empty($rdata['JALAN_NAFAS_AFTER']) ? $rdata['JALAN_NAFAS_AFTER'] : 'Paten';
	$POLA_NAFAS_AFTER	= !empty($rdata['POLA_NAFAS_AFTER']) ? $rdata['POLA_NAFAS_AFTER'] : 'Normal';	
	$SIRKULASI_AFTER	= !empty($rdata['SIRKULASI_AFTER']) ? $rdata['SIRKULASI_AFTER'] : 'Nadi kuat dan regular';							
	$AKRAL_AFTER	= !empty($rdata['AKRAL_AFTER']) ? $rdata['AKRAL_AFTER'] : 'Hangat';		
	$ALAT_PERIKSA	= !empty($rdata['ALAT_PERIKSA']) ? $rdata['ALAT_PERIKSA'] : '';							
	$warna_gelang = ($rpx[0]['JENISKELAMIN']=='L')?'Biru Muda':'Merah Muda';	  					
	$PEMASANG_GELANG_IDENTITAS = !empty($rdata['PEMASANG_GELANG_IDENTITAS']) ? $rdata['PEMASANG_GELANG_IDENTITAS'] : $this->simrs->get_nama_karyawan(session()->get('idp'));
	$WARNA_GELANG_IDENTITAS = !empty($rdata['WARNA_GELANG_IDENTITAS']) ? $rdata['WARNA_GELANG_IDENTITAS'] : $warna_gelang;		
	$PEMASANG_GELANG_PENANDA = !empty($rdata['PEMASANG_GELANG_PENANDA']) ? $rdata['PEMASANG_GELANG_PENANDA'] : $this->simrs->get_nama_karyawan(session()->get('idp'));	
	$WARNA_GELANG_PENANDA = !empty($rdata['WARNA_GELANG_PENANDA']) ? $rdata['WARNA_GELANG_PENANDA'] : '';					
							
	$_arrvar_perawat =[
	'STATUS_HAMIL',
	'HAMIL_G',
	'HAMIL_P',
	'HAMIL_AB',
	'USIA_KEHAMILAN',
	'HPHT',
	'LAIN_LAIN',
	'PEMERIKSAAN_PENUNJANG',
	'EDUKASI_PASIEN',
	'BERKAS_DIBAWA',
	'BERKAS_KETERANGAN',
	'KETERGANTUNGAN','SPESIALIS_IGD',
	'TGL_EVALUASI',
	'KONDISI_PASIEN',
	'GCS_AFTER',
	'TEKANAN_DARAH_AFTER',
	'TEKANAN_DARAH_DIASTOLE_AFTER',
	'SUHU_AFTER',
	'NADI_AFTER',
	'SPO2_AFTER',
	'RR_AFTER',
	'NATIONAL_EWS_SCORE',
	'PEDRIATIC_EWS_SCORE',
	'DOWN_SCORE','EVALUASI_A_AFTER','EVALUASI_P_AFTER','TRANSPORTASI_PULANG'];	
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
	endforeach;						
	$NADI_NOTE_AFTER = 	!empty($rdata['NADI_NOTE_AFTER']) ? $rdata['NADI_NOTE_AFTER'] : '0';	
	$_arrvar_perawat_anak =['FLACC_WAJAH','FLACC_KAKI','FLACC_AKTIFITAS','FLACC_MENANGIS','FLACC_BERSUARA','FLACC_SKOR'];
	foreach ( $_arrvar_perawat_anak as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
	endforeach;						
	$RESIKO_DEKUBITUS_1= (!empty($rdata['RESIKO_DEKUBITUS_1']) OR @$rdata['RESIKO_DEKUBITUS_1']!='')?@$rdata['RESIKO_DEKUBITUS_1']:'0';
	$RESIKO_DEKUBITUS_2= (!empty($rdata['RESIKO_DEKUBITUS_2']) OR @$rdata['RESIKO_DEKUBITUS_2']!='')?@$rdata['RESIKO_DEKUBITUS_2']:'0';
	$RESIKO_DEKUBITUS_3= (!empty($rdata['RESIKO_DEKUBITUS_3']) OR @$rdata['RESIKO_DEKUBITUS_3']!='')?@$rdata['RESIKO_DEKUBITUS_3']:'0';
	$RESIKO_DEKUBITUS_4= (!empty($rdata['RESIKO_DEKUBITUS_4']) OR @$rdata['RESIKO_DEKUBITUS_4']!='')?@$rdata['RESIKO_DEKUBITUS_4']:'0';
	$RESIKO_DEKUBITUS_5= (!empty($rdata['RESIKO_DEKUBITUS_5']) OR @$rdata['RESIKO_DEKUBITUS_5']!='')?@$rdata['RESIKO_DEKUBITUS_5']:'0';
	$LOKASI_DEKUBITUS= (!empty($rdata['LOKASI_DEKUBITUS']) OR @$rdata['LOKASI_DEKUBITUS']!='')?@$rdata['LOKASI_DEKUBITUS']:'';

	$_arrvar_perawat =['OBYEKTIF_LAIN',
	'PENUNJANG_RADIOLOGI',
	'PENUNJANG_ECG',
	'PLANNING'];	
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
	endforeach;	
					

	$TGL_KONTROL =!empty($rdata['TGL_KONTROL']) ? date('d-m-Y',strtotime($rdata['TGL_KONTROL'] )): '';
	$tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
	$jam_mulai =  !empty($rdata['jam_mulai']) ? date('H:i:s',strtotime($rdata['jam_mulai'])) : '';


if ($total_rows==0) {
?>

 <div class="row pb-2">  
	<div class="col text-center">
		<button type="button" class="mulai btn btn-info btn-md">MULAI PERIKSA</button> &nbsp; 
		<button type="button" class="batal btn btn-warning btn-md">BATAL PERIKSA</button>
	</div>
</div>
<?php } ?>

<?php
if ($total_rows  > 0 ) {
	$url_print = ($KASUS_BL_PERAWAT=='1')?'print_asperawat_gd':'print_asperawat_gd';
?>												 
<div class="text-right pb-1">
<a href="<?=base_url()?>igd/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
</div>	
<br>
<?php } ?>
 
 <form method="post" name="myform" id="myform" action="<?=base_url()?>igd/save_asperawat_gd">
		<?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
		<?=hidden_('txtidkamar',$kdpoly)?>
		<?=hidden_('baru','1')?>
		<?=hidden_('txtID', $id_diagnosakep)?>
		<?=hidden_('txtid_detail',$ID_DETAIL)?>
		<?=hidden_('txtkode_rm',$koderm)?> 

<?php
  include (APPPATH."Views/igd/forms/fasperawat_gd.php");
?>
  
	<div class="text-left p-2 sticky-save-button">
	<?php
	if ($total_rows > 0 ) {
		if (session()->get('idprofesi')!='6') {
			echo '';
		} else  if (trim($rdata['created_by'])!='0' && $rdata['created_by']==session()->get('idp') && session()->get('idprofesi')=='6') {
			echo btn_submit();
		}
		else  if (trim($rdata['created_by'])=='0' && session()->get('idprofesi')=='6') {
			echo btn_submit();
		}  
		else  if (trim($rdata['created_by'])!='0' && $rdata['created_by']!=session()->get('idp') && session()->get('idprofesi')=='6') {
			echo '';
		}  
		
	} else if ($total_rows==0 ) {
		if (session()->get('idprofesi')=='6') { 
			echo btn_submit();
		} else {
			echo '';
		}
	}
	?>
		 
	</div>
	<p>&nbsp;</p>
 </form>
 <?php } else { echo '<h3 class="text-red">Triase Belum Diisi, <a href="'.base_url().'igd/triase?idx='.$idxdaftar.'&idp='.$idxpasien.'">Klik Disini</a> untuk isi triase </h3>'; } ?>


            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>

<script>
function toTimeZone(time, zone) {
    var format = 'HH:mm:ss';
    return moment(time, format).tz(zone).format(format);
}

$(document).ready( function () {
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


<?php if (@$jam_mulai=='') {	?>        
$('form#myform').hide();
<?php } else { ?>
$('form#myform').show();	
<?php } ?>

 $('button.mulai').on('click', function(event){
	 event.preventDefault();
	 $('form#myform').show().slideDown('fast');
	 var d = new Date();
	 var curr_hour = d.getHours();
	 var curr_min = d.getMinutes();
	 var curr_sec = d.getSeconds();
	 var time = curr_hour + ":" + curr_min+ ":" + curr_sec;
	 var cur_time = toTimeZone(time,'Asia/Jakarta');

$('button.mulai').hide(); 

	 <?php if (@$jam_mulai=='') { ?>
	 $("#start_daftar").val(cur_time);
	 $("#txttgl_periksa").val('<?=@$tanggal_diag?>');
	 <?php } else { ?>
	 $("#start_daftar").val('<?=$jam_mulai?>');
		$("#txttgl_periksa").val('<?=$tanggal_diag?>');
		<?php } ?>

 })

 $('button.batal,input[name=resetfrm]').on('click', function(event){
     event.preventDefault();
    
    $(':input').not(':button, :submit, :reset, :hidden').removeAttr('checked').removeAttr('selected').not(':checkbox, :radio, select').val('');
       <?php if (@$total_rows==0) { ?> 
		    $('button.mulai').show();
        $('form#myform').hide().slideUp('fast');
		    <? } ?>
     });
	
 $("#txtbb, #txttb").on('input',function() {
    
    var weight = parseInt($('#txtbb').val(), 10);
    var height = parseInt($('#txttb').val(), 10);
    var bmi = weight / (height / 100 * height / 100);
	
    $('#txtimt').val(isNaN(bmi) ? '' : (bmi).toFixed(2));
});
	
	 $( "#txttgl_kontrol,#txthpht" ).datepicker({
changeMonth: true,
changeYear: true,
yearRange: "-1:+1",
dateFormat: "dd-mm-yy"
});

/* s: askep script */
var oTable = $('#listdata_askep').DataTable({
    paging: false,
    scrollY: '200px',
	scrollCollapse: true
	
 });

 $checks = $("input#askep_diagnosis");
	 $("input#askep_diagnosis").on('change',function(){
	  var idstring2 = new Array();
        $("input#askep_diagnosis:checked").each(function() {
          idstring2.push($(this).val());
        });
		var idstring3 = idstring2.join("#");	
	   $.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_penyebab:'true'},function(data){
		  $('#penyebabpilih').html(data);
      
		})
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_gejala:'true'},function(data){
		  $('#gejalapilih').html(data);
	  })
		
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_luaran:'true'},function(data){
		  $('#luaranpilih').html(data);
	  })
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_kriteriahasil:'true'},function(data){
		  $('#kriteriahasilpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_int_observasi:'true'},function(data){
		  $('#int_observasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_int_terapeutik:'true'},function(data){
		  $('#int_terapeutikpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_int_edukasi:'true'},function(data){
		  $('#int_edukasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_int_kolaborasi:'true'},function(data){
		  $('#int_kolaborasipilih').html(data);
	  })  
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_imp_observasi:'true'},function(data){
		  $('#imp_observasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_imp_terapeutik:'true'},function(data){
		  $('#imp_terapeutikpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_imp_edukasi:'true'},function(data){
		  $('#imp_edukasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_imp_kolaborasi:'true'},function(data){
		  $('#imp_kolaborasipilih').html(data);
	  })   
		 
  });
	/* e: sdki script */  

	/* s: nyeri */
<?php if (@$NYERI==1) { ?>
$('div#adanyeri').show();	
<?php }  else {
?>
$('div#adanyeri').hide();
<?php } ?>
$('input:radio[name=selnyeri]').change(function(event){
 	event.preventDefault();
 	var val = $('input:radio[name=selnyeri]:checked'); 
     if (val.val()==1) {
     	$('div#adanyeri').show();
     	$('#selskor_nyeri,#selskala_nyeri').addClass('required');
	   } else {
     	$('div#adanyeri').hide();
     	$('#selskor_nyeri').removeClass('required').val('');
		  $('#selskala_nyeri').removeClass('required').removeAttr('checked');
     }

 }); 
/* e: nyeri */	

/* s: skoring FLACC */
$('input#selflacc_1,input#selflacc_2,input#selflacc_3,input#selflacc_4,input#selflacc_5').on('change',function(event){
 	event.preventDefault();
	<?php 
		for ($i=1;$i<=5;$i++) :  
			echo 'var flacc'.$i.' = $(\'input#selflacc_'.$i.':checked\').attr(\'data-skor\');'; 
			echo  '$(\'span#skor_flacc_'.$i.'\').text(flacc'.$i.');';
		endfor; 
	 ?>
	
	 var total_flacc = getNum(parseInt(flacc1))+getNum(parseInt(flacc2))+getNum(parseInt(flacc3))+getNum(parseInt(flacc4))+getNum(parseInt(flacc5));
	 if (total_flacc==0) { 
	  var hasil_flacc ='Tidak Nyeri';
	 } else if (total_flacc>=1 && total_flacc<=3) { 
	  var hasil_flacc ='Nyeri Ringan';
	 } else if (total_flacc>=4 && total_flacc<=6) { 
	  var hasil_flacc ='Nyeri Sedang';
	 } else if (total_flacc>=7 && total_flacc<=9) { 
	  var hasil_flacc ='Nyeri Berat';
	 } else if (total_flacc==10) { 
	  var hasil_flacc ='Nyeri Sangat Berat';
	 } else {
	   var hasil_gizi='';
	 }
	 $('#flacc_kesimpulan').text(hasil_flacc);	
	 $('#total_skor_flacc').text(total_flacc);	
	 $('input#txtskor_flacc').val(total_flacc);	
	 
	});
 	/* e: skoring FLACC */
	
	/* s: skoring resiko jatuh */
 	$('input#selresiko_jatuh_1,input#selresiko_jatuh_2').on('change', function() {
 	
	 var test = $('input#selresiko_jatuh_2').val();
	 //console.log(test);
	<?php 
	for ($i=1;$i<=2;$i++) :  
 		echo 'var resiko_jatuh'.$i.' = $(\'input#selresiko_jatuh_'.$i.':checked\').attr(\'data-skor\');'; 
	endfor; ?>
	
	 var total = getNum(parseInt(resiko_jatuh1))+getNum(parseInt(resiko_jatuh2));
	 
	 if (total==1) {
		 var hasil_jatuh ='Resiko Rendah';
	 } else if (total==2){
	    var hasil_jatuh ='Resiko Tinggi';	 
	 } else if (total==0 && total==''){
	    var hasil_jatuh = 'Tidak Beresiko'; 	 
	 }
	 
	 $('#resiko_jatuh_skor').text(hasil_jatuh);	
	
	 $('input#txtresiko_jatuh_skor').val(total);	
	 
	});
 /* e: skoring resiko jatuh */
	
 /* s: skoring malnutrisi */
	<?php if(@$RESIKO_MALNUTRISI_3=='1') { ?>
	$('#diagkhusus_ya').show();
	 $('#seldiagkhusus').addClass('required');
  <?php } else { ?>
	$('#diagkhusus_ya').hide();
	 $('#seldiagkhusus').prop('checked', false).removeClass('required');
  $('#txtseldiagkhusus').val('').removeClass('required');
	<?php } ?>
  $('input#selgizi_1,input#selgizi_2,input#selgizi_3').change(function(){
	<?php 
	for ($i=1;$i<=2;$i++) :  
	
 	echo 'var gizi'.$i.' = $(\'input#selgizi_'.$i.':checked\').attr(\'data-skor\');'; 
		echo  '$(\'span#skor_malnutrisi_'.$i.'\').text(gizi'.$i.');';
	 endfor; 
	 ?>
	var gizi3 = $('input#selgizi_3:checked').attr('data-skor');
	
	if (gizi3==1) {
  $('#diagkhusus_ya').show();
  $('#seldiagkhusus').addClass('required');
	} else  {
  $('#diagkhusus_ya').hide();
  $('#seldiagkhusus').prop('checked', false).removeClass('required');
  $('#txtseldiagkhusus').val('').removeClass('required');
  }	
		

	 var total_gizi = getNum(parseInt(gizi1))+getNum(parseInt(gizi2));
	if (total_gizi>=2 || gizi3==1) { 
	  var hasil_gizi ='Berisiko Malnutrisi, rujuk ke ahli gizi mendapatkan terapi gizi lebih lanjut';
	 } else {
	   var hasil_gizi='Tidak Berisiko Malnutrisi';
	 }
	 $('#gizi_kesimpulan').text(hasil_gizi);	
	 $('#total_skor_gizi').text(total_gizi);	
	 $('input#txtgizi_skor').val(total_gizi);	
	 
	});
 /* e: skoring malnutrisi */

<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txtalergi"=>"selalergi","#txtpsikologis"=>"selpsikologis","#txtekonomi"=>"selekonomi","#txtsosial"=>"selsosial","#txtbahasa"=>"selbahasa","#txtspiritual"=>"selspiritual","#txtkeyakinan"=>"selkeyakinan","#txtendema"=>"selendema","#txtlukaoperasi"=>"sellukaoperasi","#txtlukakronis"=>"sellukakronis","#txtmenjalar_nyeri"=>"selmenjalar_nyeri");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').click(function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='1') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */	
	
<?php
/* s: validate for radio  with text */
$_arrcek_ya = array("#txtbatuk"=>"selbatuk");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').on('change click',function(){
var val = $('input#<?=$kelasnya?>:checked');
	if (val.val()=='2') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>	
	
<?php
/* s: validate for radio  with text */
$_arrcek_ya = array("#txttransportasi_pulang"=>"seltransportasi_pulang");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').on('change click',function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='Lainnya') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>	
/* e : radio with text */		
	
<?php
/* s: validate for checkbox with Lain-lain */
$_arrcek_lain = array("#txtseledukasi"=>"seledukasi","#txtselberkas"=>"selberkas","#txtseldiagkhusus"=>"seldiagkhusus");
foreach ($_arrcek_lain as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>[value="Lain-lain"]').change(function() {
      if ($(this).is(':checked')) {
        $('<?=$idtext?>').addClass('required');
      } else {
        $('<?=$idtext?>').removeClass('required');
      }
    });
<?php  
} ?>	
 /* e: validate for checkbox with Lain-lain */	
	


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
				}
} );	

$( "#txttgl_evaluasi" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "dd-mm-yy",
timeFormat: "HH:mm"
});


<?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>