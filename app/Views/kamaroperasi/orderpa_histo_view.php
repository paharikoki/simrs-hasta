<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect()
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/kamaroperasi/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD OK RANAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); $jenis_layanan = '4';?> 
						 <h5 class="pt-3 border-bottom">Order Patologi Anatomi Histopatologi</h5>
             <form name="myform1" id="myform1" method="post" action="<?=base_url('kamaroperasi/save_order_histo')?>">  
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$idkamar)?>
					<?=hidden_('txtjenis_layanan', $jenis_layanan)?>
					<?=hidden_('txtjenispa', '2')?>		
					<?=hidden_('txtkelas',$kelas)?>	
          <?=hidden_('txtkdpoly',$kdpoly)?>
          <?=hidden_('kdcarabayar',$idcarabayar)?>
          <?=hidden_('txtnott',$nott)?>
          <?=hidden_('txtida',$ida)?>
							<div class="text-right pt-2 pb-2">
        <?php
        $button = btn_submit_small();

        if ( (session()->get( 'idprofesi' ) == 6
        OR session()->get( 'idprofesi' ) == 4) ) {
        echo $button;
      } else {
        echo '';
      }
        ?>
      </div>  
      <?php include (APPPATH."Views/rajal/forms/forderpa_histo.php"); ?> 
								<div class="pt-2 pb-2">
        <?php
      
      if ( (session()->get( 'idprofesi' ) == 6
      OR session()->get( 'idprofesi' ) == 4) ) {
      echo $button;
    } else {
      echo '';
    }
       
        ?>
      </div>  
            </form>
				
						
            <?php include (APPPATH."Views/ranap/forms/inc.data_orderpa_histo.php"); ?> 


            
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

  $( "#txttgl_permintaan,#txttgl_pengambilan" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$('#myform1').validate({
      onkeyup: false,
      rules: {
        "kodetarif[]":{
          required: true,
         
        }
      },
      messages: {
            "kodetarif[]":{
                required : "Pilih min 1",
        }
      }
      
  });

  $('button#btndel').on('click',  function () {
	 	if(confirm('Apakah kamu mau membatalkan order ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('kamaroperasi/orderpa_del')?>',{kode:kode},function(){
			window.location="<?=base_url('kamaroperasi/orderpa_histo?ida='.$this->request->getGet('ida').'')?>";
		});
	 	} 
		});
	  	
	
	  $('input#hasilpa').on('click',function() {
       popUp('<?=base_url()?>browse/hasilpa/<?=$idxdaftar?>/<?=$idxpasien?>');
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