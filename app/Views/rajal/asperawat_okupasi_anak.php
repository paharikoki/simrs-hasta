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
$koderm = 'RM-43c';
echo  '<h5 class="pt-3 border-bottom">Asesmen Okupasi Terapi Anak ('.$koderm.')</h5>';
$sql1 = $this->mrajal->qokupasi_terapi($idxdaftar,$idxpasien);		
     foreach ($sql1->getResultArray() as $rdata);
		$total_rows = $sql1->getNumRows();
$ID	= (!empty($rdata['ID']) OR @$rdata['ID']!='') ? $rdata['ID'] : '';
$IDRUANG = (!empty($rdata['IDRUANG']) OR @$rdata['IDRUANG']!='')?$rdata['IDRUANG']:$kdpoly;
$KASUS_BL = (!empty($rdata['KASUS_BL']) OR @$rdata['KASUS_BL']!='')?$rdata['KASUS_BL']:'';
$DIAGNOSA = (!empty($rdata['DIAGNOSA']) OR @$rdata['DIAGNOSA']!='')?$rdata['DIAGNOSA']:'';
$DOKTER_PENGIRIM = (!empty($rdata['DOKTER_PENGIRIM']) OR @$rdata['DOKTER_PENGIRIM']!='')?$rdata['DOKTER_PENGIRIM']:'';
$KELUHAN_UTAMA = (!empty($rdata['KELUHAN_UTAMA']) OR @$rdata['KELUHAN_UTAMA']!='')?$rdata['KELUHAN_UTAMA']:'';
$RIWAYAT_PENYAKIT = (!empty($rdata['RIWAYAT_PENYAKIT']) OR @$rdata['RIWAYAT_PENYAKIT']!='')?$rdata['RIWAYAT_PENYAKIT']:'';
$RIWAYAT_PENYAKIT1 = (!empty($rdata['RIWAYAT_PENYAKIT1']) OR @$rdata['RIWAYAT_PENYAKIT1']!='')?$rdata['RIWAYAT_PENYAKIT1']:'';
$PERKEMBANGAN_MILESTONE = (!empty($rdata['PERKEMBANGAN_MILESTONE']) OR @$rdata['PERKEMBANGAN_MILESTONE']!='')?$rdata['PERKEMBANGAN_MILESTONE']:'';

$_arrvar_perawat = ['PERILAKU_1','PERILAKU_2','PERILAKU_3','PERILAKU_4','PERILAKU_5','PERILAKU_6','PERILAKU_7','PERILAKU_KET1','PERILAKU_KET2','PERILAKU_KET3','PERILAKU_KET4','PERILAKU_KET5','PERILAKU_KET6','PERILAKU_KET7'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;
$_arrvar_perawat = ['SENSOMOTOR_1','SENSOMOTOR_2','SENSOMOTOR_3','SENSOMOTOR_4','SENSOMOTOR_5','SENSOMOTOR_6','SENSOMOTOR_7','SENSOMOTOR_8','SENSOMOTOR_9','SENSOMOTOR_10','SENSOMOTOR_11',
'SENSOMOTOR_12','SENSOMOTOR_13','SENSOMOTOR_14','SENSOMOTOR_15','SENSOMOTOR_16','SENSOMOTOR_17','SENSOMOTOR_KET1','SENSOMOTOR_KET2','SENSOMOTOR_KET3','SENSOMOTOR_KET4','SENSOMOTOR_KET5',
'SENSOMOTOR_KET6','SENSOMOTOR_KET7','SENSOMOTOR_KET8','SENSOMOTOR_KET9','SENSOMOTOR_KET10','SENSOMOTOR_KET11','SENSOMOTOR_KET12','SENSOMOTOR_KET13','SENSOMOTOR_KET14','SENSOMOTOR_KET15',
'SENSOMOTOR_KET16','SENSOMOTOR_KET17'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;
$_arrvar_perawat = ['KOGNITIF_1','KOGNITIF_2','KOGNITIF_3','KOGNITIF_4','KOGNITIF_5','KOGNITIF_KET1','KOGNITIF_KET2','KOGNITIF_KET3','KOGNITIF_KET4','KOGNITIF_KET5'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;

$_arrvar_perawat = ['OPA_1','OPA_2','OPA_3'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;

$_arrvar_perawat = ['TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE',
'NADI',
'SUHU'];
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	

				
$NADI_NOTE = (!empty($rdata['NADI_NOTE']) OR @$rdata['NADI_NOTE']!='')?@$rdata['NADI_NOTE']:1;

$DIAGNOSA_TERAPI = (!empty($rdata['DIAGNOSA_TERAPI']) OR @$rdata['DIAGNOSA_TERAPI']!='')?$rdata['DIAGNOSA_TERAPI']:'';
$RENCANA_INTERVENSI = (!empty($rdata['RENCANA_INTERVENSI']) OR @$rdata['RENCANA_INTERVENSI']!='')?$rdata['RENCANA_INTERVENSI']:'';
$INTERVENSI = (!empty($rdata['INTERVENSI']) OR @$rdata['INTERVENSI']!='')?$rdata['INTERVENSI']:'';
$tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
$jam_mulai =  !empty($rdata['JAM_MULAI']) ? date('H:i:s',strtotime($rdata['JAM_MULAI'])) : '';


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
	if ($KASUS_BL=='1') {
		$url_print = 'print_okupasi_anak';
	}	 else {
		$url_print = 'print_okupasi_anak';
	}										 
?>												 
<a href="<?=base_url()?>rawatjalan/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
	</div>
<br>
<?php } 

?>
    
</div>
 <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatjalan/save_asperawat_okupasi_anak">
	<?=hidden_('txtidxdaftar',$idxdaftar)?>
	<?=hidden_('txtidxpasien',$idxpasien)?>
	<?=hidden_('txtidkamar',$IDRUANG)?>
	<?=hidden_('baru',$this->request->getGet('baru'))?>
	<?=hidden_('txtID', $ID)?>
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
<a href="<?=base_url()?>rawatjalan/asperawat_okupasi_anak?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=0" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Lama"><i class="fa fa-circle-o"></i> Lama</a> 


<?php } else  if (!$this->request->getGet('baru') or $this->request->getGet('baru')=='0') {
	$jenis_kasus = 0; ?>
    
    <a href="<?=base_url()?>rawatjalan/asperawat_okupasi_anak?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=1" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Baru"><i class="fa fa-circle-o"></i> Baru</a>  &nbsp; &nbsp;

<span class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Lama</span> 


<?php 
}
echo hidden_('seljenis_kasus',$jenis_kasus); ?> 
  
		</td>
	</tr>
</table>


  <?php
  if ($this->request->getGet('baru') and $this->request->getGet('baru')==1) {
    include (APPPATH."Views/rajal/forms/fperawat_okupasi_anak.php");
  } else {
    include (APPPATH."Views/rajal/forms/fperawat_okupasi_anak.php");
  }
  ?>
    <div class="sticky-save-button p-2">
<?php
if ($total_rows > 0 ) {
	if (session()->get('idprofesi')!='6' || session()->get('idprofesi')!='13') {
	echo '';
	}
	else  if (trim($rdata['CREATED_BY'])!='0' && $rdata['CREATED_BY']==session()->get('idp') && (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='13')) {
	echo btn_submit();
	}
	else  if (trim($rdata['CREATED_BY'])=='0' && (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='13')) {
	echo btn_submit();
	}  
	else  if (trim($rdata['CREATED_BY'])!='0' && $rdata['CREATED_BY']!=session()->get('idp') && (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='13')) {
	echo '';
	}  

	} else if ($total_rows==0 ) {
	if (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='13') { 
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
	
$( "#txthpht,#txttgl_kontrol" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-10:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});



	
	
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
        txtriwayat_penyakit1: { 
          required: function(){CKEDITOR.instances.txtriwayat_penyakit1.updateElement();}
        },
        txtperkembangan: { 
          required: function(){CKEDITOR.instances.txtperkembangan.updateElement();}
        }
				
},
messages : {
txtkeluhan_utama: { required: "Harus Diisi"},
txtriwayat_penyakit: { required: "Harus Diisi"},
txtriwayat_penyakit1: { required: "Harus Diisi"},
txtperkembangan: { required: "Harus Diisi"}
},
errorPlacement: function(error, element) 
  {
    if (element.attr("name")=="txtkeluhan_utama" && element.attr("name")=="txtriwayat_penyakit" ) 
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
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>