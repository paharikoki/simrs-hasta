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
<?php include(APPPATH.'Views/igd/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD GAWAT DARURAT</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
					
             <?php 
$koderm = 'RM-00d';
echo '<h5 class="pt-3 border-bottom">Asesmen Kebidanan GD Ponek ('.$koderm.')</h5>';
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
     $ANAMNESIS	= (!empty($rdata['ANAMNESIS']) OR @$rdata['ANAMNESIS']!='')? $rdata['ANAMNESIS'] : $rt['KELUHAN_UTAMA'];
     $AUTO_ANAMNESIS	= !empty($rdata['AUTO_ANAMNESIS']) ? $rdata['AUTO_ANAMNESIS'] : '';
     $HETERO_ANAMNESIS	= !empty($rdata['HETERO_ANAMNESIS']) ? $rdata['HETERO_ANAMNESIS'] : '';
     $HETERO_ANAMNESIS_DARI	= !empty($rdata['HETERO_ANAMNESIS_DARI']) ? $rdata['HETERO_ANAMNESIS_DARI'] : '';
     $HETERO_ANAMNESIS_HUBUNGAN	= !empty($rdata['HETERO_ANAMNESIS_HUBUNGAN']) ? $rdata['HETERO_ANAMNESIS_HUBUNGAN'] : '';
     $CARA_MASUK	= !empty($rdata['CARA_MASUK']) ? $rdata['CARA_MASUK'] : 'Jalan tanpa bantuan';
		 $KDPOLY= !empty($rdata['KDPOLY']) ? $rdata['KDPOLY'] : '';
		 $created_by= !empty($rdata['created_by']) ? $rdata['created_by'] : '';	
		 $ID_DETAIL= !empty($rdata['ID_DETAIL']) ? $rdata['ID_DETAIL'] : '';	
						

		$_arrvar_perawat = ['RIWAYAT_PENYAKIT',
		'RIWAYAT_PENGOBATAN',
		'RIWAYAT_ALERGI',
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
'DOWN_SCORE','EVALUASI_A_AFTER','EVALUASI_P_AFTER','TRANSPORTASI_PULANG','DIAGNOSIS_KEB'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
$NADI_NOTE_AFTER = 	!empty($rdata['NADI_NOTE_AFTER']) ? $rdata['NADI_NOTE_AFTER'] : '0';	
$_arrvar_perawat_anak =['FLACC_WAJAH','FLACC_KAKI','FLACC_AKTIFITAS','FLACC_MENANGIS','FLACC_BERSUARA','FLACC_SKOR'];
foreach ( $_arrvar_perawat_anak as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;			
						
$_arrvar_perawat = ['LEOPOLD_I',
'LEOPOLD_II',
'LEOPOLD_III',
'LEOPOLD_IV',
'HIS',
'TBJ',
'DJJ',
'VV',
'VT'];	
foreach ( $_arrvar_perawat as $val) :  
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
						
	    $tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
      $jam_mulai =  (!empty($rdata['jam_mulai']) OR @$rdata['jam_mulai']!='') ? date('H:i:s',strtotime($rdata['jam_mulai'])) : '';

 if ($total_rows==0) {
?>

 <div class="row pb-2">  <div class="col text-center"><button type="button" class="mulai btn btn-info btn-md">MULAI PERIKSA</button> &nbsp; 
                                <button type="button" class="batal btn btn-warning btn-md">BATAL PERIKSA</button></div></div>
  <?php } ?>
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
<?php
	if ($KASUS_BL_PERAWAT=='1') {
		$url_print = 'print_asbidan_gd';
	}	 else {
		$url_print = 'print_asbidan_gd';
	}										 
?>												 
<a href="<?=base_url()?>igd/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
	</div>
<br>
<?php } 

?>
    
</div>
 <form method="post" name="myform" id="myform" action="<?=base_url()?>igd/save_asbidan_ponek">
	<?=hidden_('txtidxdaftar',$idxdaftar)?>
	<?=hidden_('txtidxpasien',$idxpasien)?>
	<?=hidden_('txtidkamar',$idkamar)?>
	<?=hidden_('baru','1')?>
	<?=hidden_('txtID', $id_diagnosakep)?>
	<?=hidden_('txtid_detail',$ID_DETAIL)?>
	<?=hidden_('txtkode_rm',$koderm)?> 
   

  <?php
  
    include (APPPATH."Views/igd/forms/fasbidan_ponek.php");
    include (APPPATH."Views/rajal/forms/inc.button_save_asbidan.php");
  ?>
 
 </form>
 <p>&nbsp;</p>
 <?php } else { echo '<h3 class="text-red">Triase Belum Diisi, <a href="'.base_url().'igd/triase?idx='.$idxdaftar.'&idp='.$idxpasien.'">Klik Disini</a> untuk isi triase </h3>'; } ?>


            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
  <link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
  function convertDateFormat(inputDate) {
  const parts = inputDate.split('-');
  if (parts.length === 3) {
    const day = parts[0];
    const month = parts[1];
    const year = parts[2];
    const newDate = `${year}-${month}-${day}`;
    return newDate;
  } else {
    return "Invalid date format";
  }
}


$('#txthpht').on('input change',function(){
			const dat1 =  $('#txthpht').prop("value");
			const date1 = new Date(convertDateFormat(dat1)); //converts string to date object
			const dat2 = '<?=date('Y-m-d')?>';
			const date2 = new Date(dat2);
			const oneWeek = 24 * 60 * 60 * 1000 * 7; // hours*minutes*seconds*milliseconds * daysonweek
			const diffDays = Math.abs((date1.getTime() - date2.getTime()) / (oneWeek));
	    $('#txtusia_kehamilan').val(diffDays.toFixed(1));
			console.log(diffDays);
	
})	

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

  <?php if (@$total_rows==0) {	 ?>        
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
           <? } else { ?>
           $("#start_daftar").val('<?=$jam_mulai?>');
					  $("#txttgl_periksa").val('<?=@$tanggal_diag?>');
            <? } ?>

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
/* s: nyeri */
<?php if (@$NYERI==1) { ?>
$('div#adanyeri').show();	
$('table#nyeri_cpot').show();		
<?php }  else {
?>
$('div#adanyeri').hide();
$('table#nyeri_cpot').hide();			
<?php } ?>
$('input:radio[name=selnyeri]').change(function(event){
 	event.preventDefault();
 	var val = $('input:radio[name=selnyeri]:checked'); 
     if (val.val()==1) {
     	$('div#adanyeri').show();
			$('table#nyeri_cpot').show();		
     	$('#selskor_nyeri,#selskala_nyeri').addClass('required');
	   } else {
     	$('div#adanyeri').hide();
     	$('#selskor_nyeri').removeClass('required').val('');
		  $('#selskala_nyeri').removeClass('required').removeAttr('checked');
			 $('table#nyeri_cpot').hide();	
     }

 }); 
/* e: nyeri */	
/* s: kehamilan ya */ 
<?php if (@$STATUS_HAMIL==1) { ?>
$('div#hamil_ya').show();	
<?php }  else {
?>
$('div#hamil_ya').hide();
<?php } ?>
$('input:radio[name=selstatus_hamil]').change(function(event){
 	event.preventDefault();
 	var val = $('input:radio[name=selstatus_hamil]:checked'); 
     if (val.val()==1) {
     	$('div#hamil_ya').show();
     	$('#txtgravida,#txtpenanda,#txtabortus,#txtusia_kehamilan,#txthpht').addClass('required');
		
     } else {
     	$('div#hamil_ya').hide();
     	$('#txtgravida,#txtpenanda,#txtabortus,#txtusia_kehamilan,#txthpht').removeClass('required').val('');
	
     }

 }); 
 /* s: kehamilan ya */ 
  /* s: askeb script */
var oTable = $('#listdata_askep').DataTable({
	paging: false,
    scrollY: '300px', 
	scrollCollapse: true,
    responsive: true,
    autoWidth: false
	
 });



 $checks = $("input#askep_diagnosis");
	 $("input#askep_diagnosis").on('change',function(){
	  var idstring2 = new Array();
        $("input#askep_diagnosis:checked").each(function() {
          idstring2.push($(this).val());
        });
		var idstring3 = idstring2.join("#");	
	   $.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_penyebab:'true'},function(data){
		  $('#penyebabpilih').html(data);
      
		})
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_gejala:'true'},function(data){
		  $('#gejalapilih').html(data);
	  })
		
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_luaran:'true'},function(data){
		  $('#luaranpilih').html(data);
	  })
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_kriteriahasil:'true'},function(data){
		  $('#kriteriahasilpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_int_observasi:'true'},function(data){
		  $('#int_observasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_int_terapeutik:'true'},function(data){
		  $('#int_terapeutikpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_int_edukasi:'true'},function(data){
		  $('#int_edukasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_int_kolaborasi:'true'},function(data){
		  $('#int_kolaborasipilih').html(data);
	  })  
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_imp_observasi:'true'},function(data){
		  $('#imp_observasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_imp_terapeutik:'true'},function(data){
		  $('#imp_terapeutikpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_imp_edukasi:'true'},function(data){
		  $('#imp_edukasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_imp_kolaborasi:'true'},function(data){
		  $('#imp_kolaborasipilih').html(data);
	  })   
		 
  });
	/* e: askeb script */  
	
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
	/* if (total_gizi<=1 && total_gizi=='') {
		 var hasil_gizi ='Tidak Berisiko Malnutrisi';
	 } 
 	 else*/ if (total_gizi>=2 || gizi3==1) { 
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
	
$('#myform').validate({
ignore: [],
debug : false,
rules: {
        txtkeluhan_utama: { 
          required: function(){CKEDITOR.instances.txtkeluhan_utama.updateElement();}
        },
	 			txtriwayat_penyakit: { 
          required: function(){CKEDITOR.instances.txtriwayat_penyakit.updateElement();}
        },
				txtriwayat_obat: { 
          required: function(){CKEDITOR.instances.txtriwayat_obat.updateElement();}
        }
				
},
messages : {
txtkeluhan_utama: { required: "Harus Diisi"},
txtriwayat_penyakit: { required: "Harus Diisi"},
txtriwayat_obat: { required: "Harus Diisi"}
},
errorPlacement: function(error, element) 
  {
    if (element.attr("name")=="txtkeluhan_utama" && element.attr("name")=="txtriwayat_penyakit" && element.attr("name")=="txtriwayat_obat") 
      {
        error.insertBefore("textarea.ckeditor");
      } else {
      error.insertAfter(element);
    }

	if ( element.prop( "type" ) == "checkbox" || element.prop( "type" ) == "radio") {
      error.insertAfter( element.closest( ".form-group" ) );
    } else {
        error.insertAfter( element );
    }
	}
})

$( "#txttgl_evaluasi" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "dd-mm-yy",
timeFormat: "HH:mm"
});
	<?php include (APPPATH."Views/rajal/forms/inc.script_btn_hasil.php"); ?>	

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