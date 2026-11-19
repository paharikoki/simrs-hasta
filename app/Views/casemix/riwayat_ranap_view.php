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
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <form method="get" id="myform" name="myform" action="">
      <div class="row match-height">
        <div class="col-3 col-md-3"><?=text_('txtnorm','','10','','[NO RM]')?></div>
        <div class="col-3 col-md-3"><?=text_('txtnama','','50','','[Nama Pasien]')?></div>
        <div class="col-3 col-md-3"><?=btn_filter_small()?></div>
      </div>
  
      </form>
      <p>&nbsp;</p>
      <table id="data" class="table table-bordered table-striped" cellspacing="0" width="98%" align="center">
        <thead class="bg-gradient-lightblue">
         <tr>
                        <th>No</th>
                        <th width="14%">No RM</th>
                        <th width="10%">Nama</th>
                        <th width="20%">Jns Kelamin</th>
                        <th width="15%">Tgl Lahir</th>
                        <th width="28%">Alamat</th>

                        <th width="13%">&nbsp;</th>
                    </tr>
                         
                    
        </thead> 
        <tbody>
        </tbody>

<tfoot>
  <tr class="bg-gradient-lightblue">
     <th width="3%">NO </th>
     
                <th width="14%">No RM</th>
                <th width="10%">Nama</th>
                <th width="20%">Jns Kelamin</th>
                <th width="15%">Tgl Lahir</th>
                <th width="28%">Alamat</th>

                <th width="13%">&nbsp;</th>
            </tr>
        
</tfoot>           
</table>                                               
<p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
  $(document).ready(function() {
    <?=$add_js?>

    $( "#txttgl1" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-10:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txttgl2" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-10:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl1" ).datepicker( "option", "maxDate", selectedDate );
}
});
      
   $("#checkAll").change(function () {
    $("input#check").prop('checked', $(this).prop("checked"));
});

  });  
</script>  
<?= $this->endSection() ?>