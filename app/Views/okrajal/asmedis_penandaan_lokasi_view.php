<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mok;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mok = new Mok();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/okrajal/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD OK RAJAL</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); $koderm = 'RM-28';  ?> 
    <?php
             echo  '<h5 class="pt-3 border-bottom">Form Penandaan Lokasi Operasi</h5>';
    ?>
     <form name="myform1" id="myform1" method="post" action="<?=base_url('okrajal/save_laporan_operasi')?>"> 
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar', $idkamar)?>
					<?=hidden_('txtjenis_layanan', '3')?>
					<?=hidden_('txtkelas',$kelas)?>	
			 		<?=hidden_('txtkode_rm',$koderm)?> 
        
           <div class="text-right p-2">
        <?php
					$button = btn_submit_small();
			 
   
      ?>
      </div>
        <?php //include (APPPATH."Views/okrajal/forms/flaporan_operasi.php"); ?> 
        <div class="text-left p-2">
        <?php
					$button = btn_submit_small();
			 
    
        ?>
       
     
      </div>  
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
	

  $("#myform1").validate( {
ignore: [],
rules: {

               "txtlaporan": {
                    required: function(){CKEDITOR.instances.txtlaporan.updateElement();}
                },
                "txtinstruksi_pasca": {
                    required: function(){CKEDITOR.instances.txtinstruksi_pasca.updateElement();}
                }
	
},
messages : {

"txtlaporan": { required: "Harus Diisi"},
"txtinstruksi_pasca": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

							if (element.attr("name")=="txtlaporan" && element.attr("name")=="txtinstruksi_pasca")
							{
												
									error.insertBefore("textarea.ckeditor");
							}

							else {
									error.insertAfter(element);
							}
				}
})

  $( "#txtjam_mulai" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    timeFormat: "HH:mm",
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txtjam_selesai" ).datetimepicker( "option", "minDate", selectedDate );
    }
  });
  $( "#txtjam_selesai" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy",
    timeFormat: "HH:mm", 
    yearRange: "-1:+1",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txtjam_mulai" ).datetimepicker( "option", "maxDate", selectedDate );
    }
  });
  var otable = $("#listdata").DataTable({
              "processing": false,
              "serverSide": false,
              "responsive": true,  
              "autoWidth": false,
              orderCellsTop: "true",
              fixedHeader: "true",
              select: "true"
  });            
  $('button#btnadd_laporan').on('click', function (e) {  
    e.preventDefault();
    var idx = $(this).data('idx');
    var idp = $(this).data('idp');
    popUp('<?=base_url()?>okrajal/add_laporan_operasi/'+idx+'/'+idp);
  });


  $('#listdata tbody').on('click', 'button#btndel', function () {   
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url()?>okrajal/batal_laporan_operasi',{kode:kode},function(data){
		window.location="<?=base_url()?>okrajal/asmedis_laporan_operasi?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>";
		});
	 } 
	});

	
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