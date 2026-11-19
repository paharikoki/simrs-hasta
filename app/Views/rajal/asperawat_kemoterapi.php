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
<style>
	table.dataTable tbody th,
	table.dataTable tbody td {
    white-space: nowrap;
}
</style>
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
						
						$koderm = 'RM-43n';
echo '  <h5 class="pt-3 border-bottom">Asesmen Keperawatan Rawat Jalan Kemoterapi ('.$koderm.')</h5>';						
$sql1 = $this->mrajal->asperawat($idxpasien,$idxdaftar,$koderm);	
     foreach ($sql1->getResultArray() as $rdata);
     $total_rows = $sql1->getNumRows();
     $id_diagnosakep	= !empty($rdata['id_diagnosakep']) ? $rdata['id_diagnosakep'] : '';
				$id_kategori	= !empty($rdata['id_kategori']) ? $rdata['id_kategori'] : '11';			
$_arrvar_perawat = ['id_diagnosis','id_penyebab','id_gejala','id_kriteria_luaran','id_kriteria_hasil','id_int_observasi','id_int_terapeutik','id_int_edukasi','id_int_kolaborasi','id_imp_observasi','id_imp_terapeutik','id_imp_edukasi','id_imp_kolaborasi']; 	

	 foreach ( $_arrvar_perawat as $val) :  
	 	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
   endforeach;
						
     $KASUS_BL_PERAWAT = !empty($rdata['KASUS_BL'])?$rdata['KASUS_BL']:'';
      $CARA_MASUK	= !empty($rdata['CARA_MASUK']) ? $rdata['CARA_MASUK'] : 'Jalan tanpa bantuan';
		 $KDPOLY= !empty($rdata['KDPOLY']) ? $rdata['KDPOLY'] : '';
		 $created_by= !empty($rdata['created_by']) ? $rdata['created_by'] : '';	
		 $ID_DETAIL= !empty($rdata['ID_DETAIL']) ? $rdata['ID_DETAIL'] : '';	
		$DPJP 	 = !empty($rdata['DPJP']) ? $rdata['DPJP'] :$dpjp;			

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

$_arrvar_perawat =['RESIKO_JATUH',
'RESIKO_JATUH_1',
'RESIKO_JATUH_2',
'RESIKO_JATUH_SKOR'];		
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
endforeach;						
												
	
$_arrvar_perawat =[
'STATUS_HAMIL',
'HAMIL_G',
'HAMIL_P',
'HAMIL_AB',
'USIA_KEHAMILAN',
'HPHT',
'LAIN_LAIN',
'PEMERIKSAAN_PENUNJANG',
'KETERGANTUNGAN'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;			
						
$_arrvar_perawat_kemo =['SIKLUS_KEMOTERAPI',
'PENUNJANG_PENDUKUNG',

'KARNOFSKY_DESKRIPSI',
'KARNOFSKY_SKOR',
'JENIS_OBAT',
'PEMASANGAN_ALAT',	
'PROTOKOL_KEMOTERAPI'];
foreach ( $_arrvar_perawat_kemo as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;		

$_arrvar_perawat_kemo =['LUKA_OPERASI',
'RIWAYAT_OPERASI',
'RIWAYAT_RADIOTERAPI',
'RIWAYAT_KEMOTERAPI',	
'REAKSI_KEMOTERAPI',
'MENSTRUASI'];
foreach ( $_arrvar_perawat_kemo as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
endforeach;		

$_arrvar_perawat =['OBYEKTIF_LAIN',
	'PENUNJANG_RADIOLOGI',
	'PENUNJANG_ECG',
	'PLANNING'];	
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
	endforeach;	
						
						
			   $TGL_KONTROL =!empty($rdata['TGL_KONTROL']) ? date('d-m-Y',strtotime($rdata['TGL_KONTROL'] )): '';			
			$TGL_OBAT_KEMOTERAPI = 	(!empty(@$rdata['TGL_OBAT_KEMOTERAPI']) OR @$rdata['TGL_OBAT_KEMOTERAPI']!='')? date('d-m-Y',strtotime(@$rdata['TGL_OBAT_KEMOTERAPI'] )):'';		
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
		$url_print = 'print_asperawat_kemoterapi_baru';
	}	 else {
		$url_print = 'print_asperawat_kemoterapi_lama';
	}										 
?>												 
<a href="<?=base_url()?>rawatjalan/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
	</div>
<br>
<? } 

?>
    
</div>
 <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatjalan/save_asperawat_kemoterapi">
			<?=hidden_('txtidxdaftar',$idxdaftar)?>
      <?=hidden_('txtidxpasien',$idxpasien)?>
			<?=hidden_('txtidkamar',$idkamar)?>
			<?=hidden_('baru',$this->request->getGet('baru'))?>
      <?=hidden_('txtID', $id_diagnosakep)?>
	    <?=hidden_('txtid_detail',$ID_DETAIL)?>
	    <?=hidden_('txtkode_rm',$koderm)?> 
   
    <table class="table table-hover">
	<tr>

		<td width="20%">Jenis Kasus</td>
		<td>
<?php 
/*if ($kasus_bl=='') {*/
if ($this->request->getGet('baru')=='1') {
	$jenis_kasus = 1;
?>
<span class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Baru</span>  &nbsp; &nbsp;
<a href="<?=base_url()?>rawatjalan/asperawat_kemoterapi?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=0" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Lama"><i class="fa fa-circle-o"></i> Lama</a> 


<?php } else  if ($this->request->getGet('baru')=='0') {
	$jenis_kasus = 0; ?>
    
    <a href="<?=base_url()?>rawatjalan/asperawat_kemoterapi?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=1" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Baru"><i class="fa fa-circle-o"></i> Baru</a>  &nbsp; &nbsp;

<span class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Lama</span> 


<?php 
}
echo hidden_('seljenis_kasus',$jenis_kasus); ?> 
  
		</td>
	</tr>
</table>


  <?php
  if ($this->request->getGet('baru') and $this->request->getGet('baru')==1) {
    include (APPPATH."Views/rajal/forms/fperawat_rajal_kemoterapi.php");
  } else {
    include (APPPATH."Views/rajal/forms/fperawat_rajal_kemoterapi_lama.php");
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
	
	 $("#txtbb, #txttb").on('input',function() {
    
    var weight = parseInt($('#txtbb').val(), 10);
    var height = parseInt($('#txttb').val(), 10);
    var bmi = weight / (height / 100 * height / 100);
	
    $('#txtimt').val(isNaN(bmi) ? '' : (bmi).toFixed(2));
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
     	$('#selskor_nyeri,#selskala_nyeri').addClass('required');
	   } else {
     	$('div#adanyeri').hide();
     	$('#selskor_nyeri').removeClass('required').val('');
		  $('#selskala_nyeri').removeClass('required').removeAttr('checked');
     }

 }); 
/* e: nyeri */	
/* s: kehamilan ya */ 
<?php if ($STATUS_HAMIL==1) { ?>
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
	
	/* s: skoring karnofsky */
 $('input#selkarnofsky_1,input#selkarnofsky_2,input#selkarnofsky_3,input#selkarnofsky_4,input#selkarnofsky_5,input#selkarnofsky_6,input#selkarnofsky_7,input#selkarnofsky_8,input#selkarnofsky_9,input#selkarnofsky_10,input#selkarnofsky_11').on('change click', function() {
 	
	<?php 
	for ($i=1;$i<=11;$i++) :  
	
 	echo 'var karnofsky'.$i.' = $(\'input#selkarnofsky_'.$i.':checked\').attr(\'data-skor\');'; 
	?>				 
	if ($('input#selkarnofsky_<?=$i?>').is(':checked')) {
			$('#karnofsky_skala_<?=$i?>').text(karnofsky<?=$i?>);
	} else {
				$('#karnofsky_skala_<?=$i?>').text('');
	}				 
	<?php 
	endfor; 
	?>
	
	 var total = getNum(parseInt(karnofsky1))+getNum(parseInt(karnofsky2))+getNum(parseInt(karnofsky3))+getNum(parseInt(karnofsky4))+getNum(parseInt(karnofsky5))+getNum(parseInt(karnofsky6))+getNum(parseInt(karnofsky7))+getNum(parseInt(karnofsky8))+getNum(parseInt(karnofsky9))+getNum(parseInt(karnofsky10))+getNum(parseInt(karnofsky11));
	 
	 if (total > 60) {
		 var hasil_karnofsky ='Dapat dilakukan Tindakan Kuratif';
	 } else {
	   var hasil_karnofsky ='Perbaikan Kondisi';	 
	 } 
	 
	 $('#karnofsky_kesimpulan').text(hasil_karnofsky);	
	 $('#karnofsky_skor').text(total);	
	 $('input#txtkarnofsky_skor').val(total);	
	 
	});
 /* e: skoring karnofsky */
	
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
	
	 
<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txtriwayat_operasi"=>"selriwayat_operasi","#txtriwayat_radioterapi"=>"selriwayat_radioterapi","#txtriwayat_kemoterapi"=>"selriwayat_kemoterapi","#txtreaksi_kemoterapi"=>"selreaksi_kemoterapi","#txtlukaoperasi"=>"sellukaoperasi","#txtmenjalar_nyeri"=>"selmenjalar_nyeri");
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
/* s: validate for checkbox with Lain-lain */
$_arrcek_lain = array("#txtselpemasangan_alat"=>"selpemasangan_alat");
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
	
$('#myform').validate();
$( "#txttgl_pemberian_obat" ).datepicker({
changeMonth: true,
changeYear: true,
yearRange: "-1:+1",
dateFormat: "dd-mm-yy"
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