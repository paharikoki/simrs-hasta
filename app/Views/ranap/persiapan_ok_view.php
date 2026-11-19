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
<?php include(APPPATH.'Views/ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 

<?php
$koderm = 'RM-76a';
echo '<h5 class="pt-3 border-bottom">Persiapan Tindakan Operasi ('.$koderm.')</h5>';
$jenis_layanan = 4;					
$sql1 = $this->mrajal->persiapan_ok($idxdaftar,$idxpasien);
foreach ($sql1->getResultArray() as $rdata);		
$total_rows = $sql1->getNumRows();			
$qk = $this->mrajal->qorder_ok(0,$idxpasien,$idxdaftar);
foreach ( $qk->getResultArray() as $rk);
$cek_order = $qk->getNumRows();
if ($cek_order > 0 ) {

$ID = (!empty($rdata['ID']) OR @$rdata['ID']!='')?@$rdata['ID']:'';
$ID_OPERATOR =  (!empty($rdata['ID_OPERATOR']) OR @$rdata['ID_OPERATOR']!='')? $rdata['ID_OPERATOR'] : '';
$ID_ANESTESI =  (!empty($rdata['ID_ANESTESI']) OR @$rdata['ID_ANESTESI']!='')? $rdata['ID_ANESTESI'] : '';
$IDTARIF =  (!empty($rdata['IDTARIF']) OR @$rdata['IDTARIF']!='')? $rdata['IDTARIF'] : '';
$RENCANA_OPERASI =  (!empty($rdata['RENCANA_OPERASI']) OR @$rdata['RENCANA_OPERASI']!='')? $rdata['RENCANA_OPERASI'] : '';
$RENCANA_PEMBIUSAN =  (!empty($rdata['RENCANA_PEMBIUSAN']) OR @$rdata['RENCANA_PEMBIUSAN']!='')? $rdata['RENCANA_PEMBIUSAN'] : '';
$TANGGAL_OPERASI =  (!empty($rdata['TANGGAL_OPERASI']) OR @$rdata['TANGGAL_OPERASI']!='')? $rdata['TANGGAL_OPERASI'] : '';

$_arrvar = ['P1','P2','P3','P4','P5','P6','P7','P8','P9','P10','P11','P12'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$_arrvar = ['DOK_ANREG_1','DOK_ANREG_2','DOK_ANREG_3','DOK_ANREG_4','DOK_ANREG_5','DOK_ANREG_6','DOK_ANREG_7'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$_arrvar = ['DOK_ANLOKAL_1','DOK_ANLOKAL_2','DOK_ANLOKAL_3','DOK_ANLOKAL_4','DOK_ANLOKAL_5','DOK_ANLOKAL_6','DOK_ANLOKAL_7','DOK_ANLOKAL_8'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$_arrvar = ['DOK_SEDASI_1','DOK_SEDASI_2','DOK_SEDASI_3','DOK_SEDASI_4','DOK_SEDASI_5','DOK_SEDASI_6'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$ALAT_BANTU =  (!empty($rdata['ALAT_BANTU']) OR @$rdata['ALAT_BANTU']!='')? $rdata['ALAT_BANTU'] : '';
$_arrvar = ['ALAT_BANTU_YA_1','ALAT_BANTU_YA_2','ALAT_BANTU_YA_3'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$CATATAN =  (!empty($rdata['CATATAN']) OR @$rdata['CATATAN']!='')? $rdata['CATATAN'] : '';
$PERAWAT_PEMINDAH =  (!empty($rdata['PERAWAT_PEMINDAH']) OR @$rdata['PERAWAT_PEMINDAH']!='')? $rdata['PERAWAT_PEMINDAH'] : '';
$PERAWAT_PENERIMA =  (!empty($rdata['PERAWAT_PENERIMA']) OR @$rdata['PERAWAT_PENERIMA']!='')? $rdata['PERAWAT_PENERIMA'] : '';
$CREATED_BY =  (!empty($rdata['CREATED_BY']) OR @$rdata['CREATED_BY']!='')? $rdata['CREATED_BY'] : '';
$CREATED_DATE =  (!empty($rdata['CREATED_DATE']) OR @$rdata['CREATED_DATE']!='')? $rdata['CREATED_DATE'] : '';
$_alatbantu_ya1 = explode('#',$ALAT_BANTU_YA_1,2); $alat1 = @$_alatbantu_ya1[0]; $alat1_jumlah = @$_alatbantu_ya1[1]; 
$_alatbantu_ya2 = explode('#',$ALAT_BANTU_YA_2,2); $alat2 = @$_alatbantu_ya2[0]; $alat2_jumlah = @$_alatbantu_ya2[1];
$_alatbantu_ya3 = explode('#',$ALAT_BANTU_YA_3,2); $alat3 = @$_alatbantu_ya3[0]; $alat3_jumlah = @$_alatbantu_ya3[1];
$sel1=$sel2='';
?>						
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
<a href="<?=base_url()?>prints/print_persiapan_ok_ranap?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Form Persiapan OK')?> </a>
</div>
<br>
<?php } 

?>
    
</div>						
<form method="post" name="myform" id="myform" action="<?=base_url()?>rawatinap/save_persiapan_ok">
		<?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
		<?=hidden_('txtidkamar',$idkamar)?>
    <?=hidden_('txtnott',$nott)?> 
    <?=hidden_('txtida',$ida)?>
		<?=hidden_('txtID', $ID)?>
		<?=hidden_('txtjenis_layanan',$jenis_layanan)?> 
			 
  <?php
    include (APPPATH."Views/rajal/forms/fpersiapan_ok.php");
 ?>
  <p>&nbsp;</p>
	<div class="text-left p-2 sticky-save-button">
	<?php
        $button = btn_submit_small();
        //echo $button;

        if ( $total_rows > 0 ) {
          if ( $CREATED_BY == session()->get('idp') ) {
            echo $button;
          } else {
            echo '';
          }
        } else  {
          if ( session()->get( 'idprofesi' ) == '4'
            OR session()->get( 'idprofesi' ) == '6' ) {
            echo $button;
          } else {
            echo '';
          }
        }
        ?>
	</div>	

 </form>
<?php } else { echo '<h5 class="text-center text-red">Belum ada Order OK</h5>'; } ?>
<p>&nbsp;</p>
 
            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
 <script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<script>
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
  $( "#txttgl_rencana" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
	
  $("#myform").validate( {
ignore: [],
rules: {
    "txtcatatan": {
        required: function(){CKEDITOR.instances.txtcatatan.updateElement();}
    }
},
messages : {

"txtcatatan": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

        if (element.attr("name")=="txtcatatan")
        {
                            
                error.insertBefore("textarea.ckeditor");
        }

        else {
                error.insertAfter(element);
        }
    }
} );	

<?php
if (@$ALAT_BANTU=='1') {
  echo '$("table#tbl_alat").show()';
 
}  else {
  echo ' $("table#tbl_alat").hide();';
}
?>

$('input#selalat_bantu').on('change', function () {
  let val = $('input#selalat_bantu:checked');
  //alert(val);
  if (val.val() == '1') {
    $('table#tbl_alat').show();
    $('#txtalat1,#txtalat1_jumlah').addClass('required');
  } else {
    $('table#tbl_alat').hide();
    $('#txtalat1,#txtalat1_jumlah').removeClass('required');
  }
})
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