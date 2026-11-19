<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lantrian;
use App\Models\Mapp;
use App\Models\Mfarmasi;
use App\Libraries\Lfarmasi;
$this->mapp = new Mapp();
$this->mfarmasi = new Mfarmasi();
$this->request = \Config\Services::request();
$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
$this->lib = new Lantrian();
$this->unit = '';
echo $this->include('farmasi/forms/fdepo');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
     
      <table id="data" class="table table-bordered table-striped table-hover" width="100%">
              <thead class="bg-gradient-cyan">
                <tr>
                <th width="8%">No</th>
                  <th>Nama</th>
                  <th>Jenis</th>
                  <th>Deskripsi</th>
                  <th>Unit</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-cyan"> 
                <tr>
                <th width="8%">No</th>
                  <th>Nama</th>
                  <th>Jenis</th>
                  <th>Deskripsi</th>
                  <th>Unit</th>
                  <th width="15%">Action</th>
                </tr>
              </tfoot>
      </table>
           
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
  <?=$add_js?>
  $('#seljenis').on('change', function() {
    let jenis = $(this).val();
    $('#txtnama').val('');
    if(jenis == '3') {
      $('.selunit').show();
      $('.selunit').html('<?= $this->helper->select_keyval('selunit', $this->unit, $this->lib->get_allpoli_array(), 'required', 'Klinik') ?>');
      unit();
    } else if(jenis == '4') {
      $('.selunit').show();
      $('.selunit').html('<?= $this->helper->select_keyval('selunit', $this->unit, $this->lib->get_allruangunit_array(), 'required', 'Ruangan') ?>');
      unit();
    } else {
      $('.selunit').hide();
      $('.selunit').html('');
    }
  });
}); /* e: doc ready */
function unit() {
  $('#selunit').on('change', function() {
    let unit = $(this).val();
    let jenis = $('#seljenis').val();
    if(jenis == '3') {
      let rajal = <?= json_encode($this->lib->get_allpoli_array()) ?>;
      $('#txtnama').val(rajal[unit]);
    } else if(jenis == '4') {
      let rajal = <?= json_encode($this->lib->get_allruangunit_array()) ?>;
      $('#txtnama').val(rajal[unit]);
    }
  });
}
</script>
<?= $this->endSection() ?>