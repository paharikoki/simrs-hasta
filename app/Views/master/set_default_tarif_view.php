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

echo $this->include('master/forms/fdefault_tarif');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
       
            <table id="data" class="table table-bordered table-striped table-hover" width="100%">
              <thead class="bg-gradient-lightblue"> 
                <tr>
                  <th width="5%">No</th>
                  <th>Poliklinik</th>
                  <th>Kelompok Pasien</th>
                  <th>Nama Tarif</th>
                
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-lightblue"> 
                <tr>
                  <th width="5%">No</th>
                  <th>Poliklinik</th>
                  <th>Kelompok Pasien</th>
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
  //  $('#txttarif').on('click', function(){
  //   open_modal('Pilih Nama Tarif','<?=base_url()?>browse/gettarif','loading..');
  //  })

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
		
		<?php if ($this->request->getGet('mod')=='edit' &&  $this->request->getGet('id')) { 
      $id = enc_dec(2, $this->request->getGet('id'));
      $q = $this->mapp->qdefault_tarif($id);
      $row = $q->getResult('array');
      $id = $row[0]['ID'];
      $idklinik = $row[0]['ID_KLINIK'];
      $idtarif = $row[0]['ID_TARIF'];?>
	  var data = '<?php echo trim(@$idtarif); ?>';
    var valArr = data.split(",");
    var i = 0, size = valArr.length;
    for (i; i < size; i++) {
        $('#selkodetarif').multiselect('select', valArr[i]);
    }
	<?php } ?> 
   
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>