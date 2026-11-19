<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
echo $this->include('master/forms/fkecamatan');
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
                  <th>Kecamatan</th>
                  <th>Kabupaten / Kota</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-lightblue"> 
                <tr>
                  <th width="5%">No</th>
                  <th>Kecamatan</th>
                  <th>Kabupaten / Kota</th>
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
   $('.select2').select2({  }).on("change", function (e) {
      $(this).valid()
  });
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>