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
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/farmasi_klinis/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD FARMASI KLINIS</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr(655,$current); ?> 
						 <h5 class="pt-3 border-bottom">Catatan Edukasi Pasien Terintegrasi</h5>
             <?php 
		 $sql2 = "SELECT *
		  FROM t_edukasi_pasien
		  WHERE IDXDAFTAR='".$idxdaftar."' and RAJAL='0' and STATUSID='1'";

$qry2 =$this->db->query($sql2);
$total_row = $qry2->getNumRows();
foreach ($qry2->getResultArray() as $rdata2);
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$TANGGAL	= !empty($rdata2['TANGGAL']) ? $rdata2['TANGGAL'] : datenow();
$TGL_JAM = !empty($rdata2['TGL_JAM']) ? $rdata2['TGL_JAM'] : datenow();
$TGL_RE_EDUKASI = !empty($rdata2['TGL_RE_EDUKASI']) ? $rdata2['TGL_RE_EDUKASI'] : datenow();
$PENERIMA_EDUKASI= !empty($rdata2['PENERIMA_EDUKASI']) ? $rdata2['PENERIMA_EDUKASI'] : '';

$CREATED_BY	= !empty($rdata2['CREATED_BY']) ? $rdata2['CREATED_BY'] : '';

$_arrvar_perawat = array('TINGGAL_BERSAMA','HAMBATAN_EDUKASI','HAMBATAN_EDUKASI_ADA','EDUKASI_KEPADA','BAHASA','BAHASA_DAERAH','BAHASA_LAIN','MENERIMA_EDUKASI','PENERJEMAH','BACA_TULIS','KEPERCAYAAN','MENERIMA_EDUKASI','CARA_EDUKASI','KEBUTUHAN_EDUKASI','KEBUTUHAN_EDUKASI_LAIN');
  foreach ( $_arrvar_perawat as $val) :  
		 ${$val} = (!empty($rdata2[''.$val.'']) OR @$rdata2[''.$val.'']!='')?@$rdata2[''.$val.'']:'';
  endforeach;

		
		if ($total_row > 0 ) {
    ?>
    <div class="text-left pb-1 pr-2"><a href="<?=base_url()?>rawatinap/print_edukasi?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&print=ok" target="_blank">
      <?=btn_print_small('btncetak','Cetak Edukasi')?>
      </a> </div>
    <?php } ?>
    <form method="post" name="myform" id="myform" action="<?=base_url()?>farmasiklinis/save_edukasi">
    <?=hidden_('txtidxdaftar',$idxdaftar)?>
    <?=hidden_('txtidxpasien',$idxpasien)?>
    <?=hidden_('txtID',$IDT)?>
    <?=hidden_('txtrajal','0')?>
    <?=hidden_('txtidkamar',$idkamar)?>
    <?=hidden_('txtnott',$nott)?> 
    <?=hidden_('txtida',$ida)?>
     
      <div class="text-right pb-2 pt-2">
       
         <?php if ($CREATED_BY=='' OR session()->get('idp')==$CREATED_BY) echo btn_submit(); ?>
     
      </div>
     <?php include (APPPATH."Views/rajal/forms/fedukasi.php"); ?>
      <div class="text-left pb-2 pt-2">
         <?php if ($CREATED_BY=='' OR session()->get('idp')==$CREATED_BY) echo btn_submit(); ?>
      </div>
    </form>


            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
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

  $('#myform').validate({
    ignore: [],
    submitHandler: function(form) {
        submitLoading(form);  
    }
  });

<?php if ($HAMBATAN_EDUKASI=='Ya') { ?>
$('#hambatan_ada').show();
<?php } else { ?>
$('#hambatan_ada').hide();
<?php } ?>
$("input#selhambatan").on('change',function(event) {
        event.preventDefault();
        var val = $('input:radio[name=selhambatan]:checked'); 
     if (val.val()=='Ya') {
		$('#hambatan_ada').show();
     	$('#selhambatan_ada').addClass('required');
	 } else {
		$('#hambatan_ada').hide();
    $('#selhambatan_ada').removeClass('required'); 
		
	 }
    });
	
$("input#selkebutuhan_edukasi").on('change',function(event) {
        event.preventDefault();
        var val = $('input:checkbox[name=selkebutuhan_edukasi]:checked'); 
     if (val.val()=='Lain-Lain') {
     	$('#txtkebutuhan_edukasi').addClass('required');
	 } else {
	 	$('#txtkebutuhan_edukasi').removeClass('required').val(''); 
	 }
    });	

$('input[name="selbahasa[]"][value="Daerah"]').change(function() {
    if ($(this).is(':checked')) {
      $('select#txtbahasa_daerah').addClass('required');
    } else {
      $('select#txtbahasa_daerah').removeClass('required').val('');
    }
});
	
$('input[name="selbahasa[]"][value="Lain-lain"]').change(function() {
    if ($(this).is(':checked')) {
      $('#txtbahasa_lain').addClass('required');
    } else {
      $('#txtbahasa_lain').removeClass('required').val('');
    }
});

$('#datalist td').on('click', 'a#btndel', function () {
	 	if(confirm('Do You Want to Delete This Data?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('farmasiklinis/edukasi_detail_del')?>',{kode:kode},function(){
			window.location="<?=base_url('farmasiklinis/edukasi_pasien?ida='.$this->request->getGet('ida').'')?>";
		});
	 	} 
		});
	  

	$('button#btnadd_edukasi').on('click', function (event) {
      event.preventDefault();
		popUp('<?=base_url()?>rawatjalan/form_edukasi_detail/<?=enc_dec(1,$IDT)?>/<?=$idkamar?>');
    })
	
	
$( "#txttgl_edukasi,#txttgl_reedukasi" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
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