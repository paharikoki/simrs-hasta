<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
echo $this->include('pembayaran/forms/fhutang');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Hutang Pasien</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <table id="data" class="table table-bordered table-striped table-responsive table-hover" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="7%">NO RM</th>
            <th width="15%">Nama Pasien</th>
            <th width="5%">Tgl Lahir</th>
            <th width="10%">Alamat</th> 
            <th width="7%">Hutang</th>
            <th width="40%">Keterangan</th>
            <th width="10%">Proses</th>            
          </tr>
                    
        </thead> 
        <tbody>
        </tbody>

        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th>Total Hutang</th>
            <th align="right"><?php 
            $total = $this->mreg->qhutangpasien_total();
            echo numformat($total);
            ?></th>
            <th></th>
            <th>Proses</th>                
          </tr>
        </tfoot>           
        </table>                                               
        <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
$(document).ready( function () {
  <?=$add_js?>

  $( "#txttgl" ).datetimepicker({
  changeMonth: true,
  changeYear: true,
  yearRange: "-100:+0",
  dateFormat: "yy-mm-dd",
  timeFormat: "HH:mm"
  });
        

}); /* e: doc ready */
</script>
<?= $this->endSection() ?>