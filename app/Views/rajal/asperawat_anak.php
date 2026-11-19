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
$koderm = 'RM-43c';
echo  '<h5 class="pt-3 border-bottom">Asesmen Keperawatan Rawat Jalan Anak ('.$koderm.')</h5>';
$sql1 = $this->mrajal->asperawat($idxpasien,$idxdaftar,$koderm);		
     foreach ($sql1->getResultArray() as $rdata);
		$total_rows = $sql1->getNumRows();
		$id_diagnosakep	= !empty($rdata['id_diagnosakep']) ? $rdata['id_diagnosakep'] : '';
		$id_kategori	= !empty($rdata['id_kategori']) ? $rdata['id_kategori'] : '11';
		$_arrvar_perawat = ['id_diagnosis','id_penyebab','id_gejala','id_kriteria_luaran','id_kriteria_hasil','id_int_observasi','id_int_terapeutik','id_int_edukasi','id_int_kolaborasi','id_imp_observasi','id_imp_terapeutik','id_imp_edukasi','id_imp_kolaborasi']; 	

	foreach ( $_arrvar_perawat as $val) :  
	 	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
   	endforeach;
						
		$KASUS_BL_PERAWAT = (!empty($rdata['KASUS_BL']) OR @$rdata['KASUS_BL']!='')?$rdata['KASUS_BL']:'';
		$ANAMNESIS	= !empty($rdata['ANAMNESIS']) ? $rdata['ANAMNESIS'] : '';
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
		 $RIWAYAT_IMUNISASI= !empty($rdata['RIWAYAT_IMUNISASI']) ? $rdata['RIWAYAT_IMUNISASI'] : '1#2#3#4#6#10#11#12';	
$_arrvar_perawat = ['GCS',
'TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE',										
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'SUHU',
'PERNAFASAN',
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
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
				
$NADI_NOTE = (!empty($rdata['NADI_NOTE']) OR @$rdata['NADI_NOTE']!='')?@$rdata['NADI_NOTE']:1;					
											
 $RESIKO_MALNUTRISI_1	=( !empty($rdata['RESIKO_MALNUTRISI_1']) OR @$rdata['RESIKO_MALNUTRISI_1']!='') ? $rdata['RESIKO_MALNUTRISI_1'] : 'Tidak ada penurunan berat badan#0';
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
'MASALAH_KEYAKINAN',
'POLA_NAFAS',
'AKRAL',
'KONJUNGTIVA',
'BATUK',
'ENDEMA',
'LUKA_OPERASI',
'LUKA_KRONIS',
'KULIT',
'INTEGRITAS_KULIT',
'TURGOR'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
endforeach;		
						
$_arrvar_perawat =['LAIN_LAIN',
'PEMERIKSAAN_PENUNJANG',
'EDUKASI_PASIEN',
'BERKAS_DIBAWA',
'BERKAS_KETERANGAN',
'KETERGANTUNGAN'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
						
$_arrvar_perawat =['OBYEKTIF_LAIN',
	'PENUNJANG_RADIOLOGI',
	'PENUNJANG_ECG',
	'PLANNING'];	
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
	endforeach;	

$_arrvar_perawat_anak =['FLACC_WAJAH','FLACC_KAKI','FLACC_AKTIFITAS','FLACC_MENANGIS','FLACC_BERSUARA','FLACC_SKOR','VAKSIN_ULANG','MINUM_ASI','TUMBUH_KEMBANG'];
foreach ( $_arrvar_perawat_anak as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
						
	    $TGL_KONTROL =!empty($rdata['TGL_KONTROL']) ? date('d-m-Y',strtotime($rdata['TGL_KONTROL'] )): '';
			$tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
      $jam_mulai =  !empty($rdata['jam_mulai']) ? date('H:i:s',strtotime($rdata['jam_mulai'])) : '';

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
		$url_print = 'print_asperawat_anak_baru';
	}	 else {
		$url_print = 'print_asperawat_anak_lama';
	}										 
?>												 
<a href="<?=base_url()?>rawatjalan/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
	</div>
<br>
<?php } 

?>
    
</div>
 <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatjalan/save_asperawat_anak">
	<?=hidden_('txtidxdaftar',$idxdaftar)?>
	<?=hidden_('txtidxpasien',$idxpasien)?>
	<?=hidden_('txtidkamar',$kdpoly)?>
	<?=hidden_('baru',$this->request->getGet('baru'))?>
	<?=hidden_('txtID', $id_diagnosakep)?>
	<?=hidden_('txtid_detail',$ID_DETAIL)?>
	<?=hidden_('txtkode_rm',$koderm)?> 
    
    <table class="table table-hover">
	<tr>

		<td width="20%">Jenis Kasus </td>
		<td>
<?php 
/*if ($kasus_bl=='') {*/
if ($this->request->getGet('baru')=='1') {
	$jenis_kasus = 1;
?>
<span class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Baru</span>  &nbsp; &nbsp;
<a href="<?=base_url()?>rawatjalan/asperawat_anak?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=0" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Lama"><i class="fa fa-circle-o"></i> Lama</a> 


<?php } else  if (!$this->request->getGet('baru') or $this->request->getGet('baru')=='0') {
	$jenis_kasus = 0; ?>
    
    <a href="<?=base_url()?>rawatjalan/asperawat_anak?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=1" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Baru"><i class="fa fa-circle-o"></i> Baru</a>  &nbsp; &nbsp;

<span class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Lama</span> 


<?php 
}
echo hidden_('seljenis_kasus',$jenis_kasus); ?> 
  
		</td>
	</tr>
</table>


  <?php
  if ($this->request->getGet('baru') and $this->request->getGet('baru')==1) {
    include (APPPATH."Views/rajal/forms/fperawat_rajal_anak.php");
  } else {
    include (APPPATH."Views/rajal/forms/fperawat_rajal_anak_lama.php");
  }
 
  ?>
   <div class="sticky-save-button p-2">
<?php
if ($total_rows > 0 ) {
	if (session()->get('idprofesi')!='6') {
	echo '';
	}
	else  if (trim($rdata['created_by'])!='0' && $rdata['created_by']==session()->get('idp') && session()->get('idprofesi')=='6') {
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


<?php if ($jam_mulai=='') {	?>        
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
	
/* s: nyeri */
<?php if ($NYERI==1) { ?>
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
			<?php if ($umur_th_only < 3) { ?>
     	 $('#selskor_nyeri,#selskala_nyeri').removeClass('required');
			 	$('#selflacc_1,#selflacc_2,#selflacc_3,#selflacc_4,#selflacc_5').addClass('required');
			<?php } else { ?>
			 	$('#selskor_nyeri,#selskala_nyeri').addClass('required');
			<?php } ?> 
	   } else {
     	$('div#adanyeri').hide();
     	$('#selskor_nyeri').removeClass('required').val('');
		  $('#selskala_nyeri').removeClass('required').removeAttr('checked');
			$('#selflacc_1,#selflacc_2,#selflacc_3,#selflacc_4,#selflacc_5').removeClass('required').removeAttr('checked');
     }

 }); 
/* e: nyeri */	

 /* s: askep script */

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

	
	 /* s: skoring FLACC */

  $('input#selflacc_1,input#selflacc_2,input#selflacc_3,input#selflacc_4,input#selflacc_5').change(function(event){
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
	   var hasil_flacc='';
	 }
	 $('#flacc_kesimpulan').text(hasil_flacc);	
	 $('#total_skor_flacc').text(total_flacc);	
	 $('input#txtskor_flacc').val(total_flacc);	
	 
	});
 /* e: skoring FLACC */
	
	 /* s: skoring resiko jatuh */
 $('input#selresiko_jatuh_1,input#selresiko_jatuh_2').on('change', function() {
 	
	 var test = $('input#selresiko_jatuh_2').val();
	 console.log(test);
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
	<?php if($RESIKO_MALNUTRISI_4=='1') { ?>
		$('#diagkhusus_ya').show();
	 $('#seldiagkhusus').addClass('required');
  <?php } else { ?>
	$('#diagkhusus_ya').hide();
	 $('#seldiagkhusus').prop('checked', false).removeClass('required');
  $('#txtseldiagkhusus').val('').removeClass('required');
	<?php } ?>
  $('input#selgizi_1,input#selgizi_2,input#selgizi_3,input#selgizi_4').change(function(event){
 	event.preventDefault();
	<?php 
	for ($i=1;$i<=4;$i++) :  
	
 	echo 'var gizi'.$i.' = $(\'input#selgizi_'.$i.':checked\').attr(\'data-skor\');'; 
		echo  '$(\'span#skor_malnutrisi_'.$i.'\').text(gizi'.$i.');';
	 endfor; 
	 ?>

var gizi4 = $('input#selgizi_4:checked').attr('data-skor');
	
	if (gizi4==1) {
  $('#diagkhusus_ya').show();
  $('#seldiagkhusus').addClass('required');
	} else  {
  $('#diagkhusus_ya').hide();
  $('#seldiagkhusus').prop('checked', false).removeClass('required');
  $('#txtseldiagkhusus').val('').removeClass('required');
  }		 

		var total_gizi = getNum(parseInt(gizi1))+getNum(parseInt(gizi2))+getNum(parseInt(gizi3))+getNum(parseInt(gizi4));
   if (total_gizi==0) { 
	  var hasil_gizi ='Risiko Rendah';
	 } else if (total_gizi>=1 && total_gizi<=3) {
	   var hasil_gizi='Risiko Sedang';
	 } else if (total_gizi>=4 && total_gizi<=5) {
	   var hasil_gizi='Risiko Tinggi';
	 } else {
	   var hasil_gizi='';
	 }
	 $('#gizi_kesimpulan').text(hasil_gizi);	
	 $('#total_skor_gizi').text(total_gizi);	
	 $('input#txtgizi_skor').val(total_gizi);	
	 
	});
 /* e: skoring malnutrisi */

<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txtalergi"=>"selalergi","#txtminum_asi"=>"selminum_asi","#txttumbuh_kembang"=>"seltumbuh_kembang","#txtvaksin_ulang"=>"selvaksin_ulang","#txtpsikologis"=>"selpsikologis","#txtekonomi"=>"selekonomi","#txtsosial"=>"selsosial","#txtbahasa"=>"selbahasa","#txtspiritual"=>"selspiritual","#txtkeyakinan"=>"selkeyakinan","#txtendema"=>"selendema","#txtlukaoperasi"=>"sellukaoperasi","#txtlukakronis"=>"sellukakronis","#txtmenjalar_nyeri"=>"selmenjalar_nyeri","#txtselgizi_4"=>"selgizi_4");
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
$('input#<?=$kelasnya?>').click(function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='2') {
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
$_arrcek_lain = array("#txtseledukasi"=>"seledukasi","#txtselberkas"=>"selberkas","#txtseldiagkhusus"=>"seldiagkhusus","#txtselriwayat_imunisasi"=>"selriwayat_imunisasi");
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
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>