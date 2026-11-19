<?php 
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->db = db_connect()
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
include APPPATH.'Views/master/forms/fkelompok_lab.php';
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Kelompok Tarif Lab</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
            <table id="data" class="table table-bordered table-striped" width="100%">
              <thead>
                <tr class="bg-gradient-lightblue">
                  <th width="8%">No</th>
                  <th width="15%">Nama Kelompok</th>
                  <th>Nama Tarif</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot> 
                <tr class="bg-gradient-lightblue">
                  <th width="8%">No</th>
                  <th width="15%">Nama Kelompok</th>
                  <th>Nama Tarif</th>
                  <th width="15%">Action</th>
              
                </tr>
              </tfoot>
            </table>
            </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link rel="stylesheet" href="<?=PLUGIN_URL?>bs-multiselect/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?=PLUGIN_URL?>bs-multiselect/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   $('#selkodetarif').multiselect({
          nonSelectedText: '[Pilih Tarif]',
          buttonWidth: 200,
          includeSelectAllOption: true,
          enableCaseInsensitiveFiltering: true,
          enableClickableOptGroups: true,
          filterPlaceholder: 'Cari...',
          enableFiltering: true,
          maxHeight: 450      
    });
		
		<?php if ($this->request->getGet('mod')=='edit' && @$kodetarif!='') { ?>

	  var data = '<?php echo trim($kodetarif); ?>';
    var valArr = data.split(",");
    var i = 0, size = valArr.length;
    for (i; i < size; i++) {
        $('#selkodetarif').multiselect('select', valArr[i]);
    }
	<?php } ?> 
   
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>