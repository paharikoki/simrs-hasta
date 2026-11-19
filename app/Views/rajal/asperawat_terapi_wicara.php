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

 $koderm = 'RM-130a';
 echo '<h5 class="pt-3 border-bottom">Asesmen Terapi Wicara Rawat Jalan ('.$koderm.')</h5>';	
$sql1 = $this->mrajal->qterapi_wicara($idxdaftar,$idxpasien);
foreach ($sql1->getResultArray() as $rdata);
$total_rows = $sql1->getNumRows();
$ID	= (!empty($rdata['ID']) OR @$rdata['ID']!='') ? $rdata['ID'] : '';
$IDRUANG = (!empty($rdata['IDRUANG']) OR @$rdata['IDRUANG']!='')?$rdata['IDRUANG']:$idkamar;
$KASUS_BL = (!empty($rdata['KASUS_BL']) OR @$rdata['KASUS_BL']!='')?$rdata['KASUS_BL']:'';
$DIAGNOSA = (!empty($rdata['DIAGNOSA']) OR @$rdata['DIAGNOSA']!='')?$rdata['DIAGNOSA']:'';
$DOKTER_PENGIRIM = (!empty($rdata['DOKTER_PENGIRIM']) OR @$rdata['DOKTER_PENGIRIM']!='')?$rdata['DOKTER_PENGIRIM']:'';
$KELUHAN_UTAMA = (!empty($rdata['KELUHAN_UTAMA']) OR @$rdata['KELUHAN_UTAMA']!='')?$rdata['KELUHAN_UTAMA']:'';
$RIWAYAT_PENYAKIT = (!empty($rdata['RIWAYAT_PENYAKIT']) OR @$rdata['RIWAYAT_PENYAKIT']!='')?$rdata['RIWAYAT_PENYAKIT']:'';

$_arrvar_perawat = ['BAHASA_1','BAHASA_2','BAHASA_KET_1','BAHASA_KET_2','BICARA_1','BICARA_2','BICARA_3','BICARA_4','BICARA_5','BICARA_KET_1',
'BICARA_KET_2','BICARA_KET_3','BICARA_KET_4','BICARA_KET_5'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;

$SUARA_1 = (!empty($rdata['SUARA_1']) OR @$rdata['SUARA_1']!='')?$rdata['SUARA_1']:'';
$SUARA_KET_1 = (!empty($rdata['SUARA_KET_1']) OR @$rdata['SUARA_KET_1']!='')?$rdata['SUARA_KET_1']:'';
$IRAMA_1 = (!empty($rdata['IRAMA_1']) OR @$rdata['IRAMA_1']!='')?$rdata['IRAMA_1']:'';
$IRAMA_KET_1 = (!empty($rdata['IRAMA_KET_1']) OR @$rdata['IRAMA_KET_1']!='')?$rdata['IRAMA_KET_1']:'';

$_arrvar_perawat = ['ORAL_1','ORAL_2','ORAL_3','ORAL_4','ORAL_KET_1','ORAL_KET_2','ORAL_KET_3','ORAL_KET_4'];
foreach ( $_arrvar_perawat as $val) :  
${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;

$_arrvar_perawat = ['MAKAN_1','MAKAN_2','MAKAN_3','MAKAN_4','MAKAN_5','MAKAN_6','MAKAN_KET_1','MAKAN_KET_2','MAKAN_KET_3','MAKAN_KET_4','MAKAN_KET_5','MAKAN_KET_6'];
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
$PROGRAM_TERAPI = (!empty($rdata['PROGRAM_TERAPI']) OR @$rdata['PROGRAM_TERAPI']!='')?$rdata['PROGRAM_TERAPI']:'';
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
$url_print = 'print_terapi_wicara';
}	 else {
$url_print = 'print_terapi_wicara';
}										 
?>												 
<a href="<?=base_url()?>rawatjalan/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
</div>
<br>
<?php } 

?>
    
</div>
 <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatjalan/save_asperawat_terapi_wicara">
	<?=hidden_('txtidxdaftar',$idxdaftar)?>
	<?=hidden_('txtidxpasien',$idxpasien)?>
	<?=hidden_('txtidkamar',$IDRUANG)?>
	<?=hidden_('baru',$this->request->getGet('baru'))?>
	<?=hidden_('txtID', $ID)?>
	<?=hidden_('txtkode_rm',$koderm)?> 
  <?=hidden_('txtjenis_layanan','3')?>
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
<a href="<?=base_url()?>rawatjalan/asperawat_terapi_wicara?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=0" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Lama"><i class="fa fa-circle-o"></i> Lama</a> 


<?php } else  if (!$this->request->getGet('baru') or $this->request->getGet('baru')=='0') {
	$jenis_kasus = 0; ?>
    
    <a href="<?=base_url()?>rawatjalan/asperawat_terapi_wicara?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=1" class="btn btn-sm btn-default" data-toggle="tooltip" data-original-title="Klik Disini Jika Kasus Baru"><i class="fa fa-circle-o"></i> Baru</a>  &nbsp; &nbsp;

<span class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Lama</span> 


<?php 
}
echo hidden_('seljenis_kasus',$jenis_kasus); ?> 
  
		</td>
	</tr>
</table>


  <?php
  if ($this->request->getGet('baru') and $this->request->getGet('baru')==1) {
    include (APPPATH."Views/rajal/forms/fperawat_terapi_wicara.php");
  } else {
    include (APPPATH."Views/rajal/forms/fperawat_terapi_wicara.php");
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
	
	 $('#myform').validate({
ignore: [],
debug : false,
rules: {
        txtkeluhan_utama: { 
          required: function(){CKEDITOR.instances.txtkeluhan_utama.updateElement();}
        },
	 			txtriwayat_penyakit: { 
          required: function(){CKEDITOR.instances.txtriwayat_penyakit.updateElement();}
        }
				
},
messages : {
txtkeluhan_utama: { required: "Harus Diisi"},
txtriwayat_penyakit: { required: "Harus Diisi"}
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